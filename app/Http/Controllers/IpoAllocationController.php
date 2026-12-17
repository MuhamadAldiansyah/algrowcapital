<?php

namespace App\Http\Controllers;

use App\Models\IpoAllocation;
use App\Models\IpoAccountPlacement;
use App\Models\InvestorTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IpoAllocationController extends Controller
{
    /**
     * Show form to input final lot for a placement
     */
    public function create(IpoAccountPlacement $placement)
    {
        if (!$placement->ipo->canEdit()) {
            return redirect()->route('ipos.show', $placement->ipo_id)->with('error', 'Penjatahan tidak dapat diubah karena IPO sudah selesai.');
        }
        return view('ipo-allocations.create', compact('placement'));
    }

    /**
     * Store final lot and calculate usage
     */
    public function store(Request $request, IpoAccountPlacement $placement)
    {
        if (!$placement->ipo->canEdit()) {
            return redirect()->route('ipos.show', $placement->ipo_id)->with('error', 'Penjatahan tidak dapat diubah karena IPO sudah selesai.');
        }

        $validated = $request->validate([
            'lot_allocated' => 'required|integer|min:0',
            'final_price_ipo' => 'required|numeric|min:0',
        ]);

        $totalUsed = $validated['lot_allocated'] * 100 * $validated['final_price_ipo'];
        $remaining = $placement->capital_allocated - $totalUsed;

        IpoAllocation::updateOrCreate(
            ['ipo_account_placement_id' => $placement->id],
            [
                'lot_allocated' => $validated['lot_allocated'],
                'final_price_ipo' => $validated['final_price_ipo'],
                'total_used' => $totalUsed,
                'remaining_capital' => $remaining
            ]
        );

        // CREATE REFUND TRANSACTIONS
        if ($remaining > 0 && $placement->capital_allocated > 0) {
            foreach ($placement->fundings as $funding) {
                // Proportional refund
                $porsiRefund = ($funding->amount_funded / $placement->capital_allocated) * $remaining;
                
                \App\Models\InvestorTransaction::updateOrCreate(
                    [
                        'investor_id' => $funding->investor_id,
                        'description' => "Refund Sisa Modal IPO {$placement->ipo->code} ({$placement->mitraAccount->owner_name})"
                    ],
                    [
                        'amount' => $porsiRefund,
                        'type' => 'REFUND'
                    ]
                );
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Hasil penjatahan berhasil disimpan. Sisa modal telah otomatis dikembalikan ke saldo investor.',
                'redirect' => route('ipos.show', $placement->ipo_id),
            ]);
        }

        return redirect()->route('ipos.show', $placement->ipo_id)->with('success', 'Hasil penjatahan berhasil disimpan. Sisa modal telah otomatis dikembalikan ke saldo investor.');
    }

    /**
     * Show bulk allotment form
     */
    public function bulkCreate(\App\Models\Ipo $ipo)
    {
        $placements = $ipo->placements()
            ->with(['mitraAccount:id,owner_name,platform', 'allocation'])
            ->get();

        $placementsJson = $placements->map(fn($p) => [
            'placement_id' => $p->id,
            'owner_name' => strtoupper($p->mitraAccount?->owner_name ?? '-'),
            'platform' => strtoupper($p->mitraAccount?->platform ?? '-'),
            'capital_allocated' => (float) $p->capital_allocated,
            'lot_allocated' => $p->allocation ? (int) $p->allocation->lot_allocated : 0,
            'has_allocation' => $p->allocation !== null,
        ])->values()->all();

        return view('ipo-allocations.bulk', compact('ipo', 'placementsJson'));
    }

    /**
     * Store bulk allotment
     */
    public function bulkStore(Request $request, \App\Models\Ipo $ipo)
    {
        $request->validate([
            'final_price_ipo' => 'required|numeric|min:0',
            'allocations' => 'required|array',
            'allocations.*.placement_id' => 'required|exists:ipo_account_placements,id',
            'allocations.*.lot_allocated' => 'required|integer|min:0',
        ]);

        $finalPrice = (float) $request->final_price_ipo;

        DB::transaction(function() use ($request, $ipo, $finalPrice) {
            $placementIds = collect($request->allocations)->pluck('placement_id')->map(fn($id) => (int) $id)->unique()->all();
            $placements = IpoAccountPlacement::with('fundings', 'mitraAccount', 'allocation')
                ->whereIn('id', $placementIds)
                ->get()
                ->keyBy('id');

            $existingRefunds = InvestorTransaction::where('description', 'like', "Refund Sisa Modal IPO {$ipo->code} (%")
                ->get()
                ->keyBy(fn($tx) => $tx->investor_id . '|' . $tx->description);

            $now = now();
            $newAllocations = [];
            $newRefunds = [];

            foreach ($request->allocations as $data) {
                $placement = $placements->get((int) $data['placement_id']);
                if (!$placement) {
                    continue;
                }

                $lotAllocated = (int) $data['lot_allocated'];
                $totalUsed = $lotAllocated * 100 * $finalPrice;
                $remaining = $placement->capital_allocated - $totalUsed;

                if (!$placement->allocation) {
                    $newAllocations[] = [
                        'ipo_account_placement_id' => $placement->id,
                        'lot_allocated' => $lotAllocated,
                        'final_price_ipo' => $finalPrice,
                        'total_used' => $totalUsed,
                        'remaining_capital' => $remaining,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                } elseif (
                    (int) $placement->allocation->lot_allocated !== $lotAllocated ||
                    (float) $placement->allocation->final_price_ipo !== $finalPrice ||
                    (float) $placement->allocation->total_used !== (float) $totalUsed ||
                    (float) $placement->allocation->remaining_capital !== (float) $remaining
                ) {
                    $placement->allocation->update([
                        'lot_allocated' => $lotAllocated,
                        'final_price_ipo' => $finalPrice,
                        'total_used' => $totalUsed,
                        'remaining_capital' => $remaining,
                    ]);
                }

                // CREATE / UPDATE REFUND TRANSACTIONS
                if ($remaining > 0 && $placement->capital_allocated > 0 && $placement->mitraAccount) {
                    $desc = "Refund Sisa Modal IPO {$ipo->code} ({$placement->mitraAccount->owner_name})";
                    foreach ($placement->fundings as $funding) {
                        $porsiRefund = ($funding->amount_funded / $placement->capital_allocated) * $remaining;
                        $key = $funding->investor_id . '|' . $desc;
                        $existingTx = $existingRefunds->get($key);

                        if (!$existingTx) {
                            $newRefunds[] = [
                                'investor_id' => $funding->investor_id,
                                'description' => $desc,
                                'amount' => $porsiRefund,
                                'type' => 'REFUND',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        } elseif ((float) $existingTx->amount !== (float) $porsiRefund || $existingTx->type !== 'REFUND') {
                            $existingTx->update([
                                'amount' => $porsiRefund,
                                'type' => 'REFUND',
                            ]);
                        }
                    }
                }
            }

            if (!empty($newAllocations)) {
                foreach (array_chunk($newAllocations, 500) as $chunk) {
                    IpoAllocation::insert($chunk);
                }
            }

            if (!empty($newRefunds)) {
                foreach (array_chunk($newRefunds, 500) as $chunk) {
                    InvestorTransaction::insert($chunk);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Seluruh hasil penjatahan berhasil disimpan. Sisa modal otomatis dikembalikan ke saldo investor.',
                'redirect' => route('ipos.show', $ipo),
            ]);
        }

        return redirect()->route('ipos.show', $ipo)->with('success', 'Seluruh hasil penjatahan berhasil disimpan. Sisa modal otomatis dikembalikan ke saldo investor.');
    }

}
