<?php

namespace App\Http\Controllers;

use App\Models\IpoSale;
use App\Models\Ipo;
use App\Models\IpoAccountPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IpoSaleController extends Controller
{
    /**
     * Show form to input sell price for an IPO
     */
    public function create(Ipo $ipo)
    {
        if (!$ipo->canEdit()) {
            return redirect()->route('ipos.show', $ipo)->with('error', 'Data penjualan tidak dapat diubah karena IPO sudah selesai.');
        }
        // Only show accounts that have an allocation (got the shares), eager-load fundings.investor to avoid N+1
        $placements = $ipo->placements()
            ->whereHas('allocation', fn($q) => $q->where('lot_allocated', '>', 0))
            ->with(['mitraAccount:id,owner_name,platform', 'allocation', 'sale', 'fundings.investor:id,name'])
            ->get();

        $placementsJson = $placements->map(fn($p) => [
            'placement_id' => $p->id,
            'owner_name' => strtoupper($p->mitraAccount?->owner_name ?? '-'),
            'platform' => strtoupper($p->mitraAccount?->platform ?? '-'),
            'investors' => $p->fundings->map(fn($f) => strtoupper($f->investor?->name ?? '-'))->values()->all(),
            'lot_allocated' => (int) ($p->allocation?->lot_allocated ?? 0),
            'total_used' => (float) ($p->allocation?->total_used ?? 0),
            'sell_price' => $p->sale ? (float) $p->sale->sell_price : '',
            'has_sale' => $p->sale !== null,
        ])->values()->all();

        return view('ipo-sales.bulk', compact('ipo', 'placementsJson'));
    }

    /**
     * Store bulk sell prices and calculate profit per account
     */
    public function store(Request $request, Ipo $ipo)
    {
        if (!$ipo->canEdit()) {
            return redirect()->route('ipos.show', $ipo)->with('error', 'Data penjualan tidak dapat diubah karena IPO sudah selesai.');
        }

        $request->validate([
            'allocations' => 'required|array',
            'allocations.*.placement_id' => 'required|exists:ipo_account_placements,id',
            'allocations.*.sell_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function() use ($request, $ipo) {
            $placementIds = collect($request->allocations)->pluck('placement_id')->map(fn($id) => (int) $id)->unique()->all();
            $placements = IpoAccountPlacement::with('allocation', 'sale')
                ->whereIn('id', $placementIds)
                ->get()
                ->keyBy('id');

            $now = now();
            $toInsert = [];

            foreach ($request->allocations as $data) {
                $placement = $placements->get((int) $data['placement_id']);
                if (!$placement || !$placement->allocation) {
                    continue;
                }

                $sellPrice = (float) $data['sell_price'];
                $totalReturn = $placement->allocation->lot_allocated * 100 * $sellPrice;
                $taxFee = $totalReturn * 0.0025; // 0.25% transaction tax/fee
                $netProfit = $totalReturn - $placement->allocation->total_used - $taxFee;

                if (!$placement->sale) {
                    $toInsert[] = [
                        'ipo_id' => $ipo->id,
                        'ipo_account_placement_id' => $placement->id,
                        'sell_price' => $sellPrice,
                        'total_return' => $totalReturn,
                        'net_profit' => $netProfit,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                } elseif (
                    (float) $placement->sale->sell_price !== $sellPrice ||
                    (float) $placement->sale->total_return !== (float) $totalReturn ||
                    (float) $placement->sale->net_profit !== (float) $netProfit
                ) {
                    $placement->sale->update([
                        'ipo_id' => $ipo->id,
                        'sell_price' => $sellPrice,
                        'total_return' => $totalReturn,
                        'net_profit' => $netProfit,
                    ]);
                }
            }

            if (!empty($toInsert)) {
                foreach (array_chunk($toInsert, 500) as $chunk) {
                    IpoSale::insert($chunk);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Harga jual per akun disimpan. IPO sekarang masuk ke tahap Menunggu Distribusi Profit.',
                'redirect' => route('ipos.show', $ipo->id),
            ]);
        }

        return redirect()->route('ipos.show', $ipo->id)->with('success', 'Harga jual per akun disimpan. IPO sekarang masuk ke tahap Menunggu Distribusi Profit.');
    }
}
