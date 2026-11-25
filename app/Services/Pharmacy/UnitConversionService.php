<?php

namespace App\Services\Pharmacy;

use App\Models\Unit;
use InvalidArgumentException;

class UnitConversionService
{
    /**
     * Convert quantity from one unit to another (walking base-unit chain).
     */
    public function convert(float $qty, Unit $from, Unit $to): float
    {
        if ($from->id === $to->id) {
            return $qty;
        }

        $baseQty = $this->toBase($qty, $from);
        return $this->fromBase($baseQty, $to);
    }

    public function toBase(float $qty, Unit $unit): float
    {
        if (!$unit->base_unit) {
            return $qty;
        }

        $base = Unit::find($unit->base_unit);
        if (!$base) {
            return $qty;
        }

        $value = (float) ($unit->operation_value ?: 1);

        if ($unit->operator === '*') {
            $converted = $qty * $value;
        } elseif ($unit->operator === '/') {
            if ($value == 0) {
                throw new InvalidArgumentException('Invalid unit conversion divisor.');
            }
            $converted = $qty / $value;
        } else {
            $converted = $qty;
        }

        return $this->toBase($converted, $base);
    }

    public function fromBase(float $baseQty, Unit $unit): float
    {
        if (!$unit->base_unit) {
            return $baseQty;
        }

        $parent = Unit::find($unit->base_unit);
        if (!$parent) {
            return $baseQty;
        }

        $parentBase = $this->fromBase($baseQty, $parent);
        $value = (float) ($unit->operation_value ?: 1);

        if ($unit->operator === '*') {
            if ($value == 0) {
                throw new InvalidArgumentException('Invalid unit conversion divisor.');
            }
            return $parentBase / $value;
        }
        if ($unit->operator === '/') {
            return $parentBase * $value;
        }

        return $parentBase;
    }

    public function assertIndivisible(float $qty, Unit $unit): void
    {
        $indivisible = in_array(strtolower($unit->unit_name), ['tablet', 'capsule', 'piece', 'vial', 'ampoule'], true);
        if ($indivisible && abs($qty - round($qty)) > 0.0001) {
            throw new InvalidArgumentException('Fractional quantity is not allowed for '.$unit->unit_name);
        }
    }
}