<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Tenantable;

class Investor extends Model
{
    use Tenantable;
    protected $fillable = ['name', 'user_id'];

    public function fundings()
    {
        return $this->hasMany(InvestorFunding::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function transactions()
    {
        return $this->hasMany(InvestorTransaction::class);
    }

    /**
     * Batch compute available balances for a list of investor IDs in 3 queries total.
     */
    public static function availableBalancesFor(array $investorIds): array
    {
        $investorIds = array_values(array_unique(array_filter($investorIds)));
        if (empty($investorIds)) {
            return [];
        }

        $capitals = array_fill_keys($investorIds, 0.0);
        $txTotals = InvestorTransaction::whereIn('investor_id', $investorIds)
            ->selectRaw('investor_id, type, SUM(amount) as total')
            ->groupBy('investor_id', 'type')
            ->get();

        foreach ($txTotals as $row) {
            $id = $row->investor_id;
            $amt = (float) $row->total;
            if ($row->type === 'DEPOSIT' || $row->type === 'PROFIT') {
                $capitals[$id] += $amt;
            } elseif ($row->type === 'WITHDRAW') {
                $capitals[$id] -= $amt;
            }
        }

        $fundings = InvestorFunding::whereIn('investor_id', $investorIds)
            ->with('placement.allocation')
            ->get();

        $ipoIds = $fundings->map(fn($f) => $f->placement?->ipo_id)->filter()->unique()->values()->all();
        $ipoSteps = [];
        if (!empty($ipoIds)) {
            $ipos = Ipo::withoutGlobalScopes()
                ->whereIn('id', $ipoIds)
                ->withCount([
                    'placements',
                    'placements as funded_placements_count' => fn($q) => $q->where('capital_allocated', '>', 0),
                    'placements as allocated_placements_count' => fn($q) => $q->has('allocation'),
                    'placements as lot_allocated_count' => fn($q) => $q->whereHas('allocation', fn($aq) => $aq->where('lot_allocated', '>', 0)),
                    'placements as sold_placements_count' => fn($q) => $q->has('sale'),
                ])
                ->get();

            foreach ($ipos as $ipo) {
                $ipoSteps[$ipo->id] = $ipo->step;
            }
        }

        $deployments = array_fill_keys($investorIds, 0.0);
        foreach ($fundings as $funding) {
            $placement = $funding->placement;
            if (!$placement || !isset($ipoSteps[$placement->ipo_id])) {
                continue;
            }
            if ($ipoSteps[$placement->ipo_id] < 4) {
                if ($placement->allocation && $placement->capital_allocated > 0) {
                    $ratio = $funding->amount_funded / $placement->capital_allocated;
                    $deployments[$funding->investor_id] += $placement->allocation->total_used * $ratio;
                } else {
                    $deployments[$funding->investor_id] += $funding->amount_funded;
                }
            }
        }

        $balances = [];
        foreach ($investorIds as $id) {
            $balances[$id] = $capitals[$id] - $deployments[$id];
        }

        return $balances;
    }

    /**
     * Total Capital = Total Deposits - Total Withdrawals (Wallet Size)
     */
    public function getTotalCapitalAttribute()
    {
        if ($this->relationLoaded('transactions')) {
            $deposits = $this->transactions->where('type', 'DEPOSIT')->sum('amount');
            $profits = $this->transactions->where('type', 'PROFIT')->sum('amount');
            $withdrawals = $this->transactions->where('type', 'WITHDRAW')->sum('amount');
            return ($deposits + $profits) - $withdrawals;
        }

        $totals = $this->transactions()
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return (($totals['DEPOSIT'] ?? 0) + ($totals['PROFIT'] ?? 0)) - ($totals['WITHDRAW'] ?? 0);
    }

    /**
     * Active Deployment = Sum of capital currently locked in active (non-finished) IPOs
     */
    public function getActiveDeploymentAttribute()
    {
        $totalDeducted = 0;
        $ipoSteps = [];
        foreach ($this->fundings()->with('placement.ipo', 'placement.allocation')->get() as $funding) {
            $ipo = $funding->placement?->ipo;
            if (!$ipo) {
                continue;
            }
            if (!isset($ipoSteps[$ipo->id])) {
                $ipoSteps[$ipo->id] = $ipo->step;
            }
            // Only count if IPO is NOT yet finished
            if ($ipoSteps[$ipo->id] < 4) {
                if ($funding->placement->allocation && $funding->placement->capital_allocated > 0) {
                    $ratio = $funding->amount_funded / $funding->placement->capital_allocated;
                    $totalDeducted += $funding->placement->allocation->total_used * $ratio;
                } else {
                    $totalDeducted += $funding->amount_funded;
                }
            }
        }
        return $totalDeducted;
    }

    /**
     * Available Balance = Wallet Size - Active Deployment
     */
    public function getAvailableBalanceAttribute()
    {
        return $this->total_capital - $this->active_deployment;
    }

    /**
     * Total Profit earned by the investor
     */
    public function getTotalProfitAttribute()
    {
        return $this->transactions()->where('type', 'PROFIT')->sum('amount');
    }

    /**
     * Total Gross Deposit (Modal Disetor)
     */
    public function getTotalDepositAttribute()
    {
        return $this->transactions()->where('type', 'DEPOSIT')->sum('amount');
    }
}

