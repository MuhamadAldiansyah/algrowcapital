<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Tenantable;

class Ipo extends Model
{
    use Tenantable;
    protected $fillable = ['name', 'code', 'price', 'ipo_date', 'image_path', 'profit_distributed_at', 'mitra_fee_pct', 'platform_fee_pct'];

    public function placements()
    {
        return $this->hasMany(IpoAccountPlacement::class);
    }

    public function sales()
    {
        return $this->hasMany(IpoSale::class);
    }

    /**
     * Determine the current workflow step (1-5)
     */
    public function getStepAttribute()
    {
        if (
            array_key_exists('placements_count', $this->attributes) &&
            array_key_exists('funded_placements_count', $this->attributes) &&
            array_key_exists('allocated_placements_count', $this->attributes) &&
            array_key_exists('lot_allocated_count', $this->attributes) &&
            array_key_exists('sold_placements_count', $this->attributes)
        ) {
            $totalPlacements = (int) $this->attributes['placements_count'];
            $completedPlacements = (int) $this->attributes['funded_placements_count'];
            $totalAllocations = (int) $this->attributes['allocated_placements_count'];
            $allocationsWithLots = (int) $this->attributes['lot_allocated_count'];
            $totalSales = (int) $this->attributes['sold_placements_count'];
        } elseif (
            $this->relationLoaded('placements') &&
            ($this->placements->isEmpty() || (
                $this->placements->first()->relationLoaded('allocation') &&
                $this->placements->first()->relationLoaded('sale')
            ))
        ) {
            $totalPlacements = $this->placements->count();
            $completedPlacements = $this->placements->where('capital_allocated', '>', 0)->count();
            $totalAllocations = $this->placements->filter(fn($p) => $p->allocation !== null)->count();
            $allocationsWithLots = $this->placements->filter(fn($p) => $p->allocation && $p->allocation->lot_allocated > 0)->count();
            $totalSales = $this->placements->filter(fn($p) => $p->sale !== null)->count();
        } else {
            $stats = $this->placements()
                ->leftJoin('ipo_allocations', 'ipo_allocations.ipo_account_placement_id', '=', 'ipo_account_placements.id')
                ->leftJoin('ipo_sales', 'ipo_sales.ipo_account_placement_id', '=', 'ipo_account_placements.id')
                ->selectRaw('
                    COUNT(DISTINCT ipo_account_placements.id) as total_placements,
                    COUNT(DISTINCT CASE WHEN ipo_account_placements.capital_allocated > 0 THEN ipo_account_placements.id END) as funded_placements,
                    COUNT(DISTINCT ipo_allocations.ipo_account_placement_id) as total_allocations,
                    COUNT(DISTINCT CASE WHEN ipo_allocations.lot_allocated > 0 THEN ipo_allocations.ipo_account_placement_id END) as allocations_with_lots,
                    COUNT(DISTINCT ipo_sales.ipo_account_placement_id) as total_sales
                ')
                ->first();

            $totalPlacements = (int) ($stats->total_placements ?? 0);
            $completedPlacements = (int) ($stats->funded_placements ?? 0);
            $totalAllocations = (int) ($stats->total_allocations ?? 0);
            $allocationsWithLots = (int) ($stats->allocations_with_lots ?? 0);
            $totalSales = (int) ($stats->total_sales ?? 0);
        }

        // 1. Pesan Saham (Placement)
        if ($totalPlacements === 0 || $completedPlacements < $totalPlacements) {
            return 1;
        }

        if ($totalAllocations < $totalPlacements) {
            return 2; // Tunggu Penjatahan (Allotment)
        }

        // Hanya mengharapkan penjualan untuk akun yang mendapatkan jatah lot
        if ($totalSales < $allocationsWithLots) {
            return 3; // Siap Jual (Sale)
        }

        if (is_null($this->profit_distributed_at)) {
            return 4; // Menunggu Distribusi Profit
        }

        return 5; // Selesai
    }

    /**
     * Get a human-readable status label
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->step) {
            1 => 'Pesan Saham',
            2 => 'Isi Penjatahan',
            3 => 'Realisasi Jual',
            4 => 'Menunggu Distribusi',
            5 => 'Selesai',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->step) {
            1 => 'primary',
            2 => 'warning',
            3 => 'info',
            4 => 'dark',
            5 => 'success',
            default => 'secondary',
        };
    }

    /**
     * Check if the IPO can still be edited
     */
    public function canEdit(): bool
    {
        return true;
    }

    public function canDelete(): bool
    {
        return true;
    }
}
