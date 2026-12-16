<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Investor;
use App\Models\MitraAccount;
use App\Models\Ipo;
use App\Models\IpoSale;
use App\Models\InvestorTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role === 'investor') {
            $investors = Investor::with('transactions')
                ->where('user_id', $user->id)
                ->get();
            $totalAkun = \App\Models\MitraAccount::whereHas('placements.fundings.investor', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();
        } else {
            $investorsQuery = Investor::with('transactions');
            $mitraQuery = MitraAccount::where('status', 'aktif');

            if ($user->role !== 'developer') {
                $investorsQuery->where('tenant_id', $user->tenant_id);
                $mitraQuery->where('tenant_id', $user->tenant_id);
            }

            if ($user->role === 'admin') {
                $userName = $user->name;
                $mitraQuery->where(function($q) use ($userName) {
                    $q->where('handler_name', $userName)
                      ->orWhereHas('group', function($gq) use ($userName) {
                          $gq->where('handler_name', $userName);
                      });
                });
            }

            $investors = $investorsQuery->get();
            $totalAkun = $mitraQuery->count();
        }

        $ipoQuery = Ipo::query();
        if ($user->role !== 'developer') {
            $ipoQuery->where('tenant_id', $user->tenant_id);
        }
        $allIpos = $ipoQuery->latest()->get();
        $totalIpo = $allIpos->count();

        // Compute investor metrics directly from eager-loaded transactions (0 extra queries)
        $totalModal = 0;
        $totalInvestorProfit = 0;
        $investorData = $investors->map(function($investor) use (&$totalModal, &$totalInvestorProfit) {
            $deposits = 0;
            $profits = 0;
            $withdrawals = 0;

            foreach ($investor->transactions as $tx) {
                if ($tx->type === 'DEPOSIT') {
                    $deposits += $tx->amount;
                } elseif ($tx->type === 'PROFIT') {
                    $profits += $tx->amount;
                } elseif ($tx->type === 'WITHDRAW') {
                    $withdrawals += $tx->amount;
                }
            }

            $totalModal += ($deposits + $profits) - $withdrawals;
            $totalInvestorProfit += $profits;

            return [
                'name' => $investor->name,
                'capital' => $deposits > 0 ? $deposits : 1,
                'available' => 0,
                'profit' => $profits
            ];
        });

        $roi = $totalModal > 0 ? ($totalInvestorProfit / $totalModal) * 100 : 0;

        // Batch completed IPO profit calculations (2 queries total instead of 2*N)
        $completedIpos = $allIpos->filter(fn($ipo) => $ipo->profit_distributed_at !== null);
        $completedIds = $completedIpos->pluck('id');

        $grossByIpo = $completedIds->isNotEmpty()
            ? IpoSale::whereIn('ipo_id', $completedIds)
                ->selectRaw('ipo_id, SUM(net_profit) as total')
                ->groupBy('ipo_id')
                ->pluck('total', 'ipo_id')
            : collect();

        $profitTxList = $completedIds->isNotEmpty()
            ? InvestorTransaction::where('type', 'PROFIT')
                ->where('description', 'like', 'Profit Saham %')
                ->with('investor:id,tenant_id')
                ->get(['investor_id', 'description', 'amount'])
            : collect();

        $completedIposData = $completedIpos->map(function($ipo) use ($grossByIpo, $profitTxList) {
            $grossProfit = (float) ($grossByIpo[$ipo->id] ?? 0);
            $prefix = "Profit Saham {$ipo->code}";
            $netProfit = $profitTxList->sum(function($tx) use ($ipo, $prefix) {
                if ($tx->investor && (int) $tx->investor->tenant_id === (int) $ipo->tenant_id
                    && str_starts_with((string) $tx->description, $prefix)) {
                    return $tx->amount;
                }
                return 0;
            });

            return [
                'code' => $ipo->code,
                'name' => $ipo->name,
                'image_path' => $ipo->image_path,
                'gross_profit' => $grossProfit,
                'net_profit' => $netProfit,
                'mitra_share' => $grossProfit - $netProfit
            ];
        });

        // Fetch active IPO codes for TradingView
        $activeIpoTickers = $allIpos->filter(fn($ipo) => $ipo->step < 4)
            ->map(fn($ipo) => [
                'proName' => 'IDX:' . strtoupper($ipo->code),
                'title' => strtoupper($ipo->code)
            ]);

        return view('dashboard', [
            'completedIposData' => $completedIposData,
            'totalModal' => $totalModal,
            'totalAvailable' => $totalModal,
            'totalAkun' => $totalAkun,
            'totalIpo' => $totalIpo,
            'totalProfit' => $totalInvestorProfit,
            'roi' => $roi,
            'investorData' => $investorData,
            'activeIpoTickers' => $activeIpoTickers->values(),
            'onlyActiveIpos' => $activeIpoTickers->values(),
            'allIpos' => $allIpos
        ]);
    }
}
