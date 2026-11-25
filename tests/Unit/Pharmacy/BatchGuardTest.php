<?php

namespace Tests\Unit\Pharmacy;

use App\Models\ProductBatch;
use App\Services\Pharmacy\BatchGuard;
use Carbon\Carbon;
use Tests\TestCase;

class BatchGuardTest extends TestCase
{
    public function test_expired_batch_is_not_sellable(): void
    {
        $guard = new BatchGuard();
        $batch = new ProductBatch([
            'status' => 'active',
            'expired_date' => Carbon::yesterday()->toDateString(),
            'qty' => 10,
        ]);

        $this->assertFalse($guard->isSellable($batch));
    }

    public function test_active_future_batch_is_sellable(): void
    {
        $guard = new BatchGuard();
        $batch = new ProductBatch([
            'status' => 'active',
            'expired_date' => Carbon::tomorrow()->toDateString(),
            'qty' => 5,
        ]);

        $this->assertTrue($guard->isSellable($batch));
    }

    public function test_recalled_batch_is_not_sellable(): void
    {
        $guard = new BatchGuard();
        $batch = new ProductBatch([
            'status' => 'recalled',
            'expired_date' => Carbon::tomorrow()->toDateString(),
            'qty' => 5,
        ]);

        $this->assertFalse($guard->isSellable($batch));
    }
}