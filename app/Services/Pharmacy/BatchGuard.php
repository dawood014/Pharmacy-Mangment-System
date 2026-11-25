<?php

namespace App\Services\Pharmacy;

use App\Models\ProductBatch;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BatchGuard
{
    public function isSellable(ProductBatch $batch): bool
    {
        $status = $batch->status ?? 'active';

        if (!in_array($status, config('pharmacy.sellable_batch_statuses', ['active']), true)) {
            return false;
        }

        if ($batch->expired_date && Carbon::parse($batch->expired_date)->lt(Carbon::today())) {
            return false;
        }

        if (($batch->qty ?? 0) <= 0) {
            return false;
        }

        return true;
    }

    public function assertSellable(ProductBatch $batch): void
    {
        if (!$this->isSellable($batch)) {
            throw ValidationException::withMessages([
                'batch' => 'This batch cannot be sold (expired, recalled, quarantined, or out of stock).',
            ]);
        }
    }

    public function expiryTier(?string $date): string
    {
        if (!$date) {
            return 'unknown';
        }

        $expiry = Carbon::parse($date)->startOfDay();
        $today = Carbon::today();

        if ($expiry->lt($today)) {
            return 'expired';
        }

        $settings = \App\Models\PharmacySetting::query()->first();
        $d1 = $settings->expiry_alert_days_1 ?? 30;
        $d2 = $settings->expiry_alert_days_2 ?? 60;
        $d3 = $settings->expiry_alert_days_3 ?? 90;

        $days = $today->diffInDays($expiry, false);

        if ($days <= $d1) {
            return 'within_30';
        }
        if ($days <= $d2) {
            return 'within_60';
        }
        if ($days <= $d3) {
            return 'within_90';
        }

        return 'valid';
    }
}