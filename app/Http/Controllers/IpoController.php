<?php

namespace App\Http\Controllers;

use App\Models\Ipo;
use App\Models\MitraAccount;
use App\Models\IpoAccountPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class IpoController extends Controller
{
    public function index()
    {
        $ipos = Ipo::withCount([
            'placements',
            'placements as funded_placements_count' => fn($q) => $q->where('capital_allocated', '>', 0),
            'placements as allocated_placements_count' => fn($q) => $q->has('allocation'),
            'placements as lot_allocated_count' => fn($q) => $q->whereHas('allocation', fn($aq) => $aq->where('lot_allocated', '>', 0)),
            'placements as sold_placements_count' => fn($q) => $q->has('sale'),
        ])->latest('ipo_date')->paginate(10);

        return view('ipos.index', compact('ipos'));
    }

    public function report()
    {
        $ipos = Ipo::with(['placements.sale', 'placements.allocation'])->orderByDesc('id')->get();
        $txRows = \App\Models\InvestorTransaction::whereIn('type', ['PROFIT', 'WITHDRAW'])
            ->where(function($q) {
                $q->where('description', 'like', '%Profit Saham %')
                  ->orWhere('description', 'like', '%Refund Emiten %');
            })
            ->get(['type', 'description', 'amount']);

        $reportData = $ipos->map(function($ipo) use ($txRows) {
            $totalCapital = $ipo->placements->sum('capital_allocated');
            $totalUsed = $ipo->placements->sum(function($p) { return $p->allocation ? $p->allocation->total_used : 0; });
            $totalSales = $ipo->placements->sum(function($p) { return $p->sale ? $p->sale->total_return : 0; });
            $totalProfit = $ipo->placements->sum(function($p) { return $p->sale ? $p->sale->net_profit : 0; });

            $profitNeedle = "Profit Saham {$ipo->code}";
            $withdrawNeedle = "Refund Emiten {$ipo->code}";

            $totalInvestorProfit = $txRows->where('type', 'PROFIT')
                ->filter(fn($tx) => str_contains((string) $tx->description, $profitNeedle))
                ->sum('amount');

            $totalWithdrawn = $txRows->where('type', 'WITHDRAW')
                ->filter(fn($tx) => str_contains((string) $tx->description, $withdrawNeedle))
                ->sum('amount');

            return (object) [
                'ipo' => $ipo,
                'total_capital' => $totalCapital,
                'total_used' => $totalUsed,
                'total_sales' => $totalSales,
                'total_profit' => $totalProfit,
                'total_investor_profit' => $totalInvestorProfit,
                'total_withdrawn' => $totalWithdrawn,
            ];
        });

        return view('ipos.report', compact('reportData'));
    }

    public function create()
    {
        return view('ipos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:ipos,code',
            'price' => 'required|numeric|min:0',
            'ipo_date' => 'required|date',
        ]);

        Ipo::create($validated);

        return redirect()->route('ipos.index')->with('success', 'Event IPO berhasil ditambahkan.');
    }

    public function show(Ipo $ipo)
    {
        $placements = $ipo->placements()
            ->with(['mitraAccount:id,owner_name,platform', 'fundings.investor:id,name', 'allocation', 'sale'])
            ->get();

        // Bind already-loaded placements so $ipo->step / status_label / status_color run 0 extra queries
        $ipo->setRelation('placements', $placements);
        $ipoStep = $ipo->step;

        $activeMitras = MitraAccount::where('status', 'aktif')
            ->orderBy('owner_name')
            ->get(['id', 'owner_name', 'platform']);

        $investors = \App\Models\Investor::orderBy('name')->get(['id', 'name']);
        $balances = \App\Models\Investor::availableBalancesFor($investors->pluck('id')->all());

        foreach ($investors as $investor) {
            $investor->computed_balance = $balances[$investor->id] ?? 0;
        }

        // Calculate current total allocated in THIS IPO per investor (for global tracking)
        $totalsByInvestor = \App\Models\InvestorFunding::whereHas('placement', function($q) use ($ipo) {
            $q->where('ipo_id', $ipo->id);
        })->groupBy('investor_id')
          ->selectRaw('investor_id, sum(amount_funded) as total')
          ->pluck('total', 'investor_id');

        $unitPrice = (float) $ipo->price * 100;

        $placementsJson = $placements->map(function($p) use ($unitPrice) {
            $firstFunding = $p->fundings->first();
            $lot = ($firstFunding && $firstFunding->amount_funded > 0 && $unitPrice > 0)
                ? (int) floor($firstFunding->amount_funded / $unitPrice)
                : 0;

            return [
                'id' => $p->id,
                'account_id' => $p->mitra_account_id,
                'owner_name' => strtoupper($p->mitraAccount?->owner_name ?? '-'),
                'platform' => strtoupper($p->mitraAccount?->platform ?? '-'),
                'capital_allocated' => (float) $p->capital_allocated,
                'est_lot' => (int) $p->est_lot,
                'investor_id' => $firstFunding ? $firstFunding->investor_id : null,
                'amount_funded' => $firstFunding ? (float) $firstFunding->amount_funded : 0,
                'share_pct' => $firstFunding ? (float) $firstFunding->share_pct : 50,
                'lot' => $lot,
                'fundings' => $p->fundings->map(function($f) use ($p) {
                    $investorProfit = 0;
                    if ($p->sale && $p->sale->net_profit != 0 && $p->capital_allocated > 0) {
                        $shareOfNet = ($f->amount_funded / $p->capital_allocated) * $p->sale->net_profit;
                        $investorProfit = $shareOfNet * ($f->share_pct / 100);
                    }
                    return [
                        'investor_id' => $f->investor_id,
                        'investor_name' => strtoupper($f->investor?->name ?? '-'),
                        'amount_funded' => (float) $f->amount_funded,
                        'share_pct' => (float) $f->share_pct,
                        'profit' => (float) $investorProfit,
                    ];
                })->values()->all(),
                'allocation' => $p->allocation ? [
                    'lot_allocated' => (int) $p->allocation->lot_allocated,
                    'total_used' => (float) $p->allocation->total_used,
                    'remaining_capital' => (float) $p->allocation->remaining_capital,
                ] : null,
                'sale' => $p->sale ? [
                    'sell_price' => (float) $p->sale->sell_price,
                    'total_return' => (float) $p->sale->total_return,
                    'net_profit' => (float) $p->sale->net_profit,
                ] : null,
                'allocation_url' => route('ipo-allocations.create', $p),
                'sale_url' => route('ipo-sales.create', $p->ipo_id),
                'kick_url' => route('ipos.destroy-row-placement', ['ipo' => $p->ipo_id, 'account' => $p->mitra_account_id]),
            ];
        })->values()->all();

        $investorsJson = $investors->map(fn($inv) => [
            'id' => $inv->id,
            'name' => strtoupper($inv->name),
            'balance' => (float) $inv->computed_balance,
        ])->values()->all();

        $activeMitrasJson = $activeMitras->map(fn($m) => [
            'id' => $m->id,
            'name' => $m->owner_name,
        ])->values()->all();

        return view('ipos.show', compact(
            'ipo',
            'ipoStep',
            'placements',
            'investors',
            'totalsByInvestor',
            'activeMitras',
            'placementsJson',
            'investorsJson',
            'activeMitrasJson'
        ));
    }

    public function edit(Ipo $ipo)
    {
        if (!$ipo->canEdit()) {
            return redirect()->route('ipos.index')->with('error', 'Event IPO yang sudah selesai tidak dapat diedit lagi.');
        }
        return view('ipos.edit', compact('ipo'));
    }

    public function update(Request $request, Ipo $ipo)
    {
        if (!$ipo->canEdit()) {
            return redirect()->route('ipos.index')->with('error', 'Event IPO yang sudah selesai tidak dapat diubah.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:ipos,code,' . $ipo->id,
            'price' => 'required|numeric|min:0',
            'ipo_date' => 'required|date',
        ]);

        $ipo->update($validated);

        return redirect()->route('ipos.index')->with('success', 'Event IPO berhasil diperbarui.');
    }

    public function destroy(Ipo $ipo)
    {
        if (!$ipo->canDelete()) {
            return redirect()->route('ipos.index')->with('error', 'Event IPO tidak dapat dihapus karena sudah memiliki alokasi modal atau sudah selesai.');
        }

        DB::transaction(function() use ($ipo) {
            // Cleanup Profit Transactions for this IPO
            \App\Models\InvestorTransaction::where('description', 'like', "Profit Saham {$ipo->code} %")->delete();

            // Batch cleanup Placements and related data
            $placementIds = $ipo->placements()->pluck('id')->all();
            if (!empty($placementIds)) {
                \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $placementIds)->delete();
                \App\Models\IpoAllocation::whereIn('ipo_account_placement_id', $placementIds)->delete();
                \App\Models\IpoSale::whereIn('ipo_account_placement_id', $placementIds)->delete();
                $ipo->placements()->delete();
            }

            if ($ipo->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($ipo->image_path);
            }

            $ipo->delete();
        });

        return redirect()->route('ipos.index')->with('success', 'Event IPO beserta seluruh datanya berhasil dihapus.');
    }
    /**
     * POST: Select participating mitras for this IPO
     */
    public function selectMitras(Request $request, Ipo $ipo)
    {
        $request->validate([
            'mitra_ids' => 'nullable|array',
            'mitra_ids.*' => 'exists:mitra_accounts,id'
        ]);

        $selectedIds = array_values(array_unique(array_map('intval', $request->mitra_ids ?? [])));

        DB::transaction(function() use ($ipo, $selectedIds) {
            $existingIds = $ipo->placements()->pluck('mitra_account_id')->map(fn($id) => (int) $id)->all();
            $toInsert = array_values(array_diff($selectedIds, $existingIds));

            if (!empty($toInsert)) {
                $now = now();
                $rows = array_map(fn($id) => [
                    'ipo_id' => $ipo->id,
                    'mitra_account_id' => $id,
                    'capital_allocated' => 0,
                    'est_lot' => 0,
                    'mitra_share_pct' => 50,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $toInsert);

                foreach (array_chunk($rows, 500) as $chunk) {
                    IpoAccountPlacement::insert($chunk);
                }
            }

            // Find placements that were UNSELECTED and batch delete them (including their fundings & refunds)
            $unselectedPlacements = $ipo->placements()
                ->with('mitraAccount:id,owner_name')
                ->whereNotIn('mitra_account_id', $selectedIds)
                ->get(['id', 'mitra_account_id']);

            if ($unselectedPlacements->isNotEmpty()) {
                $refundDescriptions = $unselectedPlacements
                    ->map(fn($p) => $p->mitraAccount ? "Refund Sisa Modal IPO {$ipo->code} ({$p->mitraAccount->owner_name})" : null)
                    ->filter()
                    ->values()
                    ->all();

                if (!empty($refundDescriptions)) {
                    \App\Models\InvestorTransaction::where('type', 'REFUND')
                        ->whereIn('description', $refundDescriptions)
                        ->delete();
                }

                $unselectedIds = $unselectedPlacements->pluck('id')->all();
                \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $unselectedIds)->delete();
                IpoAccountPlacement::whereIn('id', $unselectedIds)->delete();
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pilihan Mitra berhasil diperbarui.',
                'redirect' => route('ipos.show', $ipo),
            ]);
        }

        return redirect()->route('ipos.show', $ipo)->with('success', 'Pilihan Mitra berhasil diperbarui.');
    }

    /**
     * Store modal allocation for accounts
     */
    public function storePlacement(Request $request, Ipo $ipo)
    {
        // Bersihkan format ribuan (titik) dari input capital jika masih string
        if ($request->has('allocations')) {
            $allocations = $request->input('allocations');
            foreach ($allocations as $idx => $alloc) {
                if (isset($alloc['investors']) && is_array($alloc['investors'])) {
                    foreach ($alloc['investors'] as $i => $inv) {
                        if (isset($inv['capital']) && is_string($inv['capital'])) {
                            $allocations[$idx]['investors'][$i]['capital'] = str_replace('.', '', $inv['capital']);
                        }
                    }
                }
            }
            $request->merge(['allocations' => $allocations]);
        }

        $request->validate([
            'allocations' => 'required|array',
            'allocations.*.account_id' => 'required|exists:mitra_accounts,id',
            'allocations.*.est_lot' => 'nullable|numeric|min:0',
            'allocations.*.mitra_share_pct' => 'nullable|numeric|min:0|max:100',
            'allocations.*.investors' => 'nullable|array',
            'allocations.*.investors.*.investor_id' => 'nullable|exists:investors,id',
            'allocations.*.investors.*.capital' => 'nullable|numeric|min:0',
            'allocations.*.investors.*.share_pct' => 'nullable|numeric|min:0|max:100',
        ]);

        // --- PRE-VALIDATION: Prepare rows & check balances/shares in batch ---
        $requestedPerInvestor = [];
        $preparedRows = [];

        foreach ($request->allocations as $data) {
            $validInvestors = collect($data['investors'] ?? [])->filter(function($inv) {
                return !empty($inv['investor_id']) && !empty($inv['capital']) && $inv['capital'] > 0;
            })->values();

            $totalCapital = $validInvestors->sum('capital');
            $investorsShare = $validInvestors->sum('share_pct');

            if ($totalCapital > 0 && $investorsShare > 100) {
                $accName = MitraAccount::find($data['account_id'])?->owner_name ?? ('ID ' . $data['account_id']);
                $errMsg = "Total bagi hasil investor untuk akun {$accName} melebihi 100%. (Saat ini: {$investorsShare}%)";
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $errMsg], 422);
                }
                return back()->withErrors(['error' => $errMsg])->withInput();
            }

            foreach ($validInvestors as $inv) {
                $invId = (int) $inv['investor_id'];
                $requestedPerInvestor[$invId] = ($requestedPerInvestor[$invId] ?? 0) + (float) $inv['capital'];
            }

            $preparedRows[] = [
                'account_id' => (int) $data['account_id'],
                'est_lot' => (int) ($data['est_lot'] ?? 0),
                'total_capital' => (float) $totalCapital,
                'mitra_share_pct' => (float) (100 - $investorsShare),
                'investors' => $validInvestors,
            ];
        }

        if (!empty($requestedPerInvestor)) {
            $invIds = array_keys($requestedPerInvestor);
            $investorsById = \App\Models\Investor::whereIn('id', $invIds)->get()->keyBy('id');
            $balances = \App\Models\Investor::availableBalancesFor($invIds);
            $alreadyInIpo = \App\Models\InvestorFunding::whereIn('investor_id', $invIds)
                ->whereHas('placement', fn($q) => $q->where('ipo_id', $ipo->id))
                ->selectRaw('investor_id, SUM(amount_funded) as total')
                ->groupBy('investor_id')
                ->pluck('total', 'investor_id');

            foreach ($requestedPerInvestor as $invId => $totalRequested) {
                $investor = $investorsById->get($invId);
                $maxAvailable = ($balances[$invId] ?? 0) + (float) ($alreadyInIpo[$invId] ?? 0);

                if ($investor && $totalRequested > $maxAvailable) {
                    $errMsg = "Total alokasi yang Anda minta untuk {$investor->name} (Rp " . number_format($totalRequested, 0, ',', '.') . ") melebihi batas saldo maksimal (Rp " . number_format($maxAvailable, 0, ',', '.') . ").";
                    if ($request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => $errMsg], 422);
                    }
                    return back()->withErrors(['error' => $errMsg])->withInput();
                }
            }
        }
        // --- END PRE-VALIDATION ---

        DB::transaction(function() use ($ipo, $preparedRows) {
            $now = now();
            $accountIds = array_column($preparedRows, 'account_id');
            $existingPlacements = $ipo->placements()
                ->whereIn('mitra_account_id', $accountIds)
                ->get()
                ->keyBy('mitra_account_id');

            $toInsertPlacements = [];
            foreach ($preparedRows as $row) {
                $existing = $existingPlacements->get($row['account_id']);
                if (!$existing) {
                    $toInsertPlacements[] = [
                        'ipo_id' => $ipo->id,
                        'mitra_account_id' => $row['account_id'],
                        'capital_allocated' => $row['total_capital'],
                        'est_lot' => $row['est_lot'],
                        'mitra_share_pct' => $row['mitra_share_pct'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                } elseif (
                    (float) $existing->capital_allocated !== $row['total_capital'] ||
                    (int) $existing->est_lot !== $row['est_lot'] ||
                    (float) $existing->mitra_share_pct !== $row['mitra_share_pct']
                ) {
                    $existing->update([
                        'capital_allocated' => $row['total_capital'],
                        'est_lot' => $row['est_lot'],
                        'mitra_share_pct' => $row['mitra_share_pct'],
                    ]);
                }
            }

            if (!empty($toInsertPlacements)) {
                foreach (array_chunk($toInsertPlacements, 500) as $chunk) {
                    IpoAccountPlacement::insert($chunk);
                }
            }

            $placementIdByAccount = $ipo->placements()
                ->whereIn('mitra_account_id', $accountIds)
                ->pluck('id', 'mitra_account_id');

            $touchedPlacementIds = $placementIdByAccount->values()->all();
            if (!empty($touchedPlacementIds)) {
                \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $touchedPlacementIds)->delete();
            }

            $newFundings = [];
            foreach ($preparedRows as $row) {
                if ($row['total_capital'] <= 0) {
                    continue;
                }
                $placementId = $placementIdByAccount->get($row['account_id']);
                if (!$placementId) {
                    continue;
                }
                foreach ($row['investors'] as $invData) {
                    $newFundings[] = [
                        'investor_id' => $invData['investor_id'],
                        'ipo_account_placement_id' => $placementId,
                        'amount_funded' => $invData['capital'],
                        'share_pct' => $invData['share_pct'] ?? 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (!empty($newFundings)) {
                foreach (array_chunk($newFundings, 500) as $chunk) {
                    \App\Models\InvestorFunding::insert($chunk);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alokasi modal dan pembagian hasil berhasil disimpan.',
                'redirect' => route('ipos.show', $ipo),
            ]);
        }

        if ($request->has('stay')) {
            return back()->with('success', 'Semua baris di halaman ini berhasil disimpan.');
        }

        return redirect()->route('ipos.show', $ipo)->with('success', 'Alokasi modal dan pembagian hasil berhasil disimpan.');
    }

    /**
     * AJAX: Bulk store placement for all unfilled Mitra Accounts
     */
    public function storeBulkPlacement(Request $request, Ipo $ipo)
    {
        $request->validate([
            'est_lot' => 'required|numeric|min:1',
            'investor_id' => 'nullable|exists:investors,id',
            'share_pct' => 'required|numeric|min:0|max:100'
        ]);

        $lot = $request->est_lot;
        $investorId = $request->investor_id;
        $sharePct = $request->share_pct;
        $capital = $lot * $ipo->price * 100;

        $investor = $investorId ? \App\Models\Investor::find($investorId) : null;

        return DB::transaction(function() use ($ipo, $lot, $investor, $capital, $sharePct) {
            // Find all active mitras that do NOT have a placement for this IPO yet
            $unfilledAccounts = MitraAccount::where('status', 'aktif')
                ->whereDoesntHave('placements', function($q) use ($ipo) {
                    $q->where('ipo_id', $ipo->id);
                })->get(['id']);

            if ($unfilledAccounts->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Semua akun Mitra aktif sudah memiliki alokasi modal.'], 400);
            }

            if ($investor) {
                $totalNeeded = $unfilledAccounts->count() * $capital;
                if ($investor->available_balance < $totalNeeded) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Saldo Investor tidak mencukupi untuk memodali {$unfilledAccounts->count()} akun. (Butuh: Rp " . number_format($totalNeeded, 0, ',', '.') . ")"
                    ], 400);
                }
            }

            $now = now();
            $accountIds = $unfilledAccounts->pluck('id')->all();
            $placementRows = array_map(fn($accId) => [
                'ipo_id' => $ipo->id,
                'mitra_account_id' => $accId,
                'capital_allocated' => $investor ? $capital : 0,
                'est_lot' => $lot,
                'mitra_share_pct' => 100 - $sharePct,
                'created_at' => $now,
                'updated_at' => $now,
            ], $accountIds);

            foreach (array_chunk($placementRows, 500) as $chunk) {
                IpoAccountPlacement::insert($chunk);
            }

            if ($investor) {
                $placementIds = $ipo->placements()
                    ->whereIn('mitra_account_id', $accountIds)
                    ->pluck('id')
                    ->all();

                $fundingRows = array_map(fn($placementId) => [
                    'investor_id' => $investor->id,
                    'ipo_account_placement_id' => $placementId,
                    'amount_funded' => $capital,
                    'share_pct' => $sharePct,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $placementIds);

                foreach (array_chunk($fundingRows, 500) as $chunk) {
                    \App\Models\InvestorFunding::insert($chunk);
                }
            }

            return response()->json(['success' => true, 'message' => "Berhasil memodali {$unfilledAccounts->count()} akun Mitra secara massal!"]);
        });
    }

    /**
     * AJAX: Store a single row placement (Per Account confirmation)
     */
    public function storeRowPlacement(Request $request, Ipo $ipo)
    {
        try {
            if ($request->has('investors') && is_array($request->input('investors'))) {
                $invs = $request->input('investors');
                foreach ($invs as $i => $inv) {
                    if (isset($inv['capital']) && is_string($inv['capital'])) {
                        $invs[$i]['capital'] = str_replace('.', '', $inv['capital']);
                    }
                }
                $request->merge(['investors' => $invs]);
            }

            $data = $request->validate([
                'account_id' => 'required|exists:mitra_accounts,id',
                'est_lot' => 'required|numeric|min:0',
                'mitra_share_pct' => 'nullable|numeric|min:0|max:100',
                'investors' => 'nullable|array',
                'investors.*.investor_id' => 'nullable|exists:investors,id',
                'investors.*.capital' => 'nullable|numeric|min:0',
                'investors.*.share_pct' => 'nullable|numeric|min:0|max:100',
            ]);

            return DB::transaction(function() use ($data, $ipo) {
                $validInvestors = collect($data['investors'] ?? [])->filter(function($inv) {
                    return !empty($inv['investor_id']) && !empty($inv['capital']) && (float) $inv['capital'] > 0;
                })->values();

                $totalCapital = (float) $validInvestors->sum('capital');
                $investorsShare = (float) $validInvestors->sum('share_pct');

                if ($totalCapital > 0 && $investorsShare > 100) {
                    return response()->json(['success' => false, 'message' => "Total bagi hasil investor tidak boleh lebih dari 100%. (Saat ini: {$investorsShare}%)"], 422);
                }

                // Batch Balance Check
                if ($validInvestors->isNotEmpty()) {
                    $invIds = $validInvestors->pluck('investor_id')->map(fn($id) => (int) $id)->unique()->all();
                    $investorsById = \App\Models\Investor::whereIn('id', $invIds)->get()->keyBy('id');
                    $balances = \App\Models\Investor::availableBalancesFor($invIds);
                    $currentRowAllocations = \App\Models\InvestorFunding::whereIn('investor_id', $invIds)
                        ->whereHas('placement', fn($q) => $q->where('ipo_id', $ipo->id)->where('mitra_account_id', $data['account_id']))
                        ->selectRaw('investor_id, SUM(amount_funded) as total')
                        ->groupBy('investor_id')
                        ->pluck('total', 'investor_id');

                    foreach ($validInvestors as $invData) {
                        $invId = (int) $invData['investor_id'];
                        $investor = $investorsById->get($invId);
                        $maxAvailable = ($balances[$invId] ?? 0) + (float) ($currentRowAllocations[$invId] ?? 0);

                        if ($investor && (float) $invData['capital'] > $maxAvailable) {
                            return response()->json(['success' => false, 'message' => "Saldo {$investor->name} tidak mencukupi. (Max: Rp " . number_format($maxAvailable, 0, ',', '.') . ")"], 422);
                        }
                    }
                }

                $placement = IpoAccountPlacement::updateOrCreate(
                    ['ipo_id' => $ipo->id, 'mitra_account_id' => $data['account_id']],
                    [
                        'capital_allocated' => $totalCapital,
                        'est_lot' => (int) $data['est_lot'],
                        'mitra_share_pct' => 100 - $investorsShare
                    ]
                );

                $placement->fundings()->delete();
                if ($totalCapital > 0 && $validInvestors->isNotEmpty()) {
                    $now = now();
                    $fundingRows = $validInvestors->map(fn($invData) => [
                        'investor_id' => (int) $invData['investor_id'],
                        'ipo_account_placement_id' => $placement->id,
                        'amount_funded' => (float) $invData['capital'],
                        'share_pct' => (float) ($invData['share_pct'] ?? 50),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])->all();

                    \App\Models\InvestorFunding::insert($fundingRows);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Baris berhasil disimpan!',
                    'capital_allocated' => $totalCapital,
                    'total_allocated' => number_format($totalCapital, 0, ',', '.')
                ]);
            });

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) a single row placement
     */
    public function destroyRowPlacement(Ipo $ipo, MitraAccount $account)
    {
        try {
            $placement = IpoAccountPlacement::where('ipo_id', $ipo->id)
                                            ->where('mitra_account_id', $account->id)
                                            ->first();
            
            if ($placement) {
                \App\Models\InvestorTransaction::where('type', 'REFUND')
                    ->where('description', "Refund Sisa Modal IPO {$ipo->code} ({$placement->mitraAccount->owner_name})")
                    ->delete();

                $placement->fundings()->delete();
                $placement->delete();
            }

            return response()->json([
                'success' => true, 
                'message' => 'Alokasi berhasil direset dan saldo dikembalikan.'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) ALL placements for this IPO
     */
    public function resetAllPlacements(Ipo $ipo)
    {
        try {
            DB::transaction(function() use ($ipo) {
                \App\Models\InvestorTransaction::where('type', 'REFUND')
                    ->where('description', 'like', "Refund Sisa Modal IPO {$ipo->code}%")
                    ->delete();

                $placementIds = $ipo->placements()->pluck('id')->all();
                if (!empty($placementIds)) {
                    \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $placementIds)->delete();
                    $ipo->placements()->delete();
                }
            });

            return response()->json(['success' => true, 'message' => 'Semua alokasi pada IPO ini berhasil direset. Dana telah dikembalikan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) ONLY the capital (fundings) for all placements in this IPO
     */
    public function resetAllCapitals(Ipo $ipo)
    {
        try {
            DB::transaction(function() use ($ipo) {
                \App\Models\InvestorTransaction::where('type', 'REFUND')
                    ->where('description', 'like', "Refund Sisa Modal IPO {$ipo->code}%")
                    ->delete();

                $placementIds = $ipo->placements()->pluck('id')->all();
                if (!empty($placementIds)) {
                    \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $placementIds)->delete();
                    $ipo->placements()->update([
                        'capital_allocated' => 0,
                        'est_lot' => 0
                    ]);
                }
            });

            return response()->json(['success' => true, 'message' => 'Semua input modal berhasil dikosongkan. Daftar Mitra tetap dipertahankan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) ALL allotments for this IPO
     */
    public function resetAllAllotments(Ipo $ipo)
    {
        try {
            DB::transaction(function() use ($ipo) {
                \App\Models\InvestorTransaction::where('type', 'REFUND')
                    ->where('description', 'like', "Refund Sisa Modal IPO {$ipo->code}%")
                    ->delete();

                $placementIds = $ipo->placements()->pluck('id')->all();
                if (!empty($placementIds)) {
                    \App\Models\IpoAllocation::whereIn('ipo_account_placement_id', $placementIds)->delete();
                }
            });

            return response()->json(['success' => true, 'message' => 'Semua Jatah Lot berhasil direset.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) ALL data for this IPO completely (Master Reset)
     */
    public function resetAllData(Ipo $ipo)
    {
        try {
            DB::transaction(function() use ($ipo) {
                // Hapus transaksi profit yang berasal dari IPO ini
                \App\Models\InvestorTransaction::where('type', 'PROFIT')
                    ->where('description', 'like', "Profit Saham {$ipo->code}%")
                    ->delete();

                // Hapus penarikan manual (WITHDRAW) yang terkait IPO ini
                \App\Models\InvestorTransaction::where('type', 'WITHDRAW')
                    ->where('description', 'like', "%Refund Emiten {$ipo->code}%")
                    ->delete();

                // Hapus pengembalian modal otomatis (REFUND) yang terkait IPO ini
                \App\Models\InvestorTransaction::where('type', 'REFUND')
                    ->where('description', 'like', "Refund Sisa Modal IPO {$ipo->code}%")
                    ->delete();

                $placementIds = $ipo->placements()->pluck('id')->all();
                if (!empty($placementIds)) {
                    \App\Models\IpoSale::whereIn('ipo_account_placement_id', $placementIds)->delete();
                    \App\Models\IpoAllocation::whereIn('ipo_account_placement_id', $placementIds)->delete();
                    \App\Models\InvestorFunding::whereIn('ipo_account_placement_id', $placementIds)->delete();
                    $ipo->placements()->delete();
                }

                $ipo->update(['profit_distributed_at' => null]);
            });

            return response()->json(['success' => true, 'message' => 'Seluruh data IPO ini berhasil direset dan dana dikembalikan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Reset (Delete) ALL sales for this IPO
     */
    public function resetAllSales(Ipo $ipo)
    {
        try {
            DB::transaction(function() use ($ipo) {
                \App\Models\InvestorTransaction::where('type', 'PROFIT')
                    ->where('description', 'like', "Profit Saham {$ipo->code}%")
                    ->delete();

                $placementIds = $ipo->placements()->pluck('id')->all();
                if (!empty($placementIds)) {
                    \App\Models\IpoSale::whereIn('ipo_account_placement_id', $placementIds)->delete();
                }
            });

            return response()->json(['success' => true, 'message' => 'Semua Hasil Penjualan berhasil direset.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Export placements for a specific IPO to CSV (Excel compatible)
     */
    public function exportPlacements(Ipo $ipo)
    {
        $placements = $ipo->placements()
            ->with(['mitraAccount', 'fundings.investor', 'allocation'])
            ->get();

        $fileName = 'Laporan_Detail_IPO_' . str_replace(' ', '_', $ipo->code) . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($placements, $ipo) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 support
            fputs($file, (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            // CSV Headers
            fputcsv($file, [
                'AKUN MITRA', 
                'PLATFORM', 
                'PEMODAL (INVESTOR)', 
                'MODAL PESANAN', 
                'ESTIMASI LOT', 
                'JATAH DAPAT (LOT)', 
                'DANA TERPAKAI', 
                'SISA DANA',
                'HASIL JUAL',
                'NET PROFIT'
            ], ';');

            foreach ($placements as $p) {
                // Combine investor names
                $investorNames = $p->fundings->map(function($f) {
                    return $f->investor->name . ' (Rp ' . number_format($f->amount_funded, 0, ',', '.') . ')';
                })->implode('; ');

                fputcsv($file, [
                    $p->mitraAccount->owner_name,
                    $p->mitraAccount->platform,
                    $investorNames,
                    'Rp. ' . number_format($p->capital_allocated, 0, ',', '.'),
                    $p->est_lot,
                    $p->allocation ? $p->allocation->lot_allocated : 0,
                    'Rp. ' . number_format($p->allocation ? $p->allocation->total_used : 0, 0, ',', '.'),
                    'Rp. ' . number_format($p->allocation ? $p->allocation->remaining_capital : 0, 0, ',', '.'),
                    'Rp. ' . number_format($p->sale ? $p->sale->total_return : 0, 0, ',', '.'),
                    'Rp. ' . number_format($p->sale ? $p->sale->net_profit : 0, 0, ',', '.'),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function exportReport()
    {
        $ipos = Ipo::with(['placements.sale', 'placements.allocation'])->orderByDesc('id')->get();
        $txRows = \App\Models\InvestorTransaction::whereIn('type', ['PROFIT', 'WITHDRAW'])
            ->where(function($q) {
                $q->where('description', 'like', '%Profit Saham %')
                  ->orWhere('description', 'like', '%Refund Emiten %');
            })
            ->get(['type', 'description', 'amount']);

        $fileName = 'Laporan_Rekap_IPO_' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($ipos, $txRows) {
            $file = fopen('php://output', 'w');
            fputs($file, (chr(0xEF) . chr(0xBB) . chr(0xBF))); // Add BOM

            fputcsv($file, [
                'EMITEN',
                'STATUS',
                'TOTAL AKUN DIMODALI',
                'MODAL MASUK',
                'HASIL PENJUALAN',
                'NET PROFIT',
                'DANA DITARIK (WITHDRAW)',
                'STATUS DANA'
            ], ';');

            foreach ($ipos as $ipo) {
                $totalCapital = $ipo->placements->sum('capital_allocated');
                $totalSales = $ipo->placements->sum(function($p) { return $p->sale ? $p->sale->total_return : 0; });
                $totalProfit = $ipo->placements->sum(function($p) { return $p->sale ? $p->sale->net_profit : 0; });

                $profitNeedle = "Profit Saham {$ipo->code}";
                $withdrawNeedle = "Refund Emiten {$ipo->code}";

                $totalInvestorProfit = $txRows->where('type', 'PROFIT')
                    ->filter(fn($tx) => str_contains((string) $tx->description, $profitNeedle))
                    ->sum('amount');

                $totalWithdrawn = $txRows->where('type', 'WITHDRAW')
                    ->filter(fn($tx) => str_contains((string) $tx->description, $withdrawNeedle))
                    ->sum('amount');

                $expectedReturn = $ipo->step >= 3 ? ($totalCapital + $totalInvestorProfit) : $totalCapital;
                $unreturned = $expectedReturn - $totalWithdrawn;
                if ($unreturned < 100) $unreturned = 0;
                $isComplete = ($ipo->step == 4) && ($unreturned <= 0);

                if($ipo->step < 3) $statusDana = 'MENUNGGU PENJUALAN';
                elseif($isComplete) $statusDana = 'CLEAR / SELESAI';
                else $statusDana = 'BELUM SELESAI (Sisa: ' . $unreturned . ')';

                fputcsv($file, [
                    $ipo->code . ' - ' . $ipo->name,
                    strtoupper($ipo->status_label),
                    $ipo->placements->count(),
                    'Rp. ' . number_format($totalCapital, 0, ',', '.'),
                    'Rp. ' . number_format($totalSales, 0, ',', '.'),
                    'Rp. ' . number_format($totalProfit, 0, ',', '.'),
                    'Rp. ' . number_format($totalWithdrawn, 0, ',', '.'),
                    $statusDana
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function tickerLive(Request $request, $ticker)
    {
        $cleanTicker = strtoupper(trim($ticker));
        if (!str_ends_with($cleanTicker, '.JK') && $cleanTicker !== '^JKSE') {
            $fullTicker = "{$cleanTicker}.JK";
        } else {
            $fullTicker = $cleanTicker;
        }

        $rangeMap = [
            '1mo' => ['range' => '1mo', 'interval' => '1d'],
            '3mo' => ['range' => '3mo', 'interval' => '1d'],
            '1y'  => ['range' => '1y',  'interval' => '1wk'],
            '5y'  => ['range' => '5y',  'interval' => '1mo'],
            'max' => ['range' => 'max', 'interval' => '1mo'],
        ];
        $reqRange = $request->query('range');
        $yfRange = $rangeMap[$reqRange]['range'] ?? '2d';
        $yfInterval = $rangeMap[$reqRange]['interval'] ?? '1m';

        $cacheKey = 'ticker_live_' . md5("{$fullTicker}_{$yfRange}_{$yfInterval}");
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if ($cached !== null) {
            return response()->json($cached);
        }

        try {
            $url = "https://query1.finance.yahoo.com/v8/finance/chart/{$fullTicker}?interval={$yfInterval}&range={$yfRange}";
            $response = \Illuminate\Support\Facades\Http::timeout(4)->get($url);
            
            if (!$response->successful()) {
                return response()->json(["error" => "No data found for {$fullTicker}", "status" => "error"]);
            }

            $data = $response->json();
            $result = $data['chart']['result'][0] ?? null;

            if (!$result || empty($result['indicators']['quote'][0]['close'])) {
                return response()->json(["error" => "No data found for {$fullTicker}", "status" => "error"]);
            }

            $closes = array_values(array_filter($result['indicators']['quote'][0]['close'], function($val) {
                return $val !== null;
            }));
            if (empty($closes)) {
                return response()->json(["error" => "No data found for {$fullTicker}", "status" => "error"]);
            }

            $currentPrice = end($closes);
            $prevClose = $reqRange
                ? $closes[0]
                : ($result['meta']['chartPreviousClose'] ?? $currentPrice);
            
            $change = $currentPrice - $prevClose;
            $changePct = $prevClose != 0 ? ($change / $prevClose) * 100 : 0;

            // Downsample closes to at most 30 points for crisp 3D bar rendering
            $maxBars = 30;
            $count = count($closes);
            $series = [];
            if ($count <= $maxBars) {
                $series = array_map(fn($v) => round($v, 2), $closes);
            } else {
                for ($i = 0; $i < $maxBars; $i++) {
                    $idx = (int) floor($i * ($count - 1) / ($maxBars - 1));
                    $series[] = round($closes[$idx], 2);
                }
            }

            $payload = [
                "symbol" => $fullTicker,
                "current_price" => round($currentPrice, 2),
                "change" => round($change, 2),
                "change_pct" => round($changePct, 2),
                "series" => $series,
                "range" => $yfRange,
                "status" => "success",
                "last_update" => date("H:i:s")
            ];
            \Illuminate\Support\Facades\Cache::put($cacheKey, $payload, 180);

            return response()->json($payload);

        } catch (\Exception $e) {
            return response()->json(["error" => $e->getMessage(), "status" => "error"]);
        }
    }
}
