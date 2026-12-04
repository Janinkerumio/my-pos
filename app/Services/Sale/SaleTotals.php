<?php

namespace App\Services\Sale;

trait SaleTotals
{
    private static function calculateTotals(array $lines): array
    {
        $subtotal = 0;
        $taxTotal = 0;
        $total = 0;
        $discountTotal = 0;

        foreach ($lines as &$line) {
            $price = $line['unit_price_cents'];
            $quantityMilli = $line['quantity_milli'];
            $gross = self::roundHalfUp($price * $quantityMilli, 1000);
            $rate = $line['tax_rate_bps'];
            $tax = $line['tax_is_inclusive']
                ? self::roundHalfUp($gross * $rate, 10000 + $rate)
                : self::roundHalfUp($gross * $rate, 10000);
            $lineSubtotal = $line['tax_is_inclusive'] ? $gross - $tax : $gross;
            $lineTotal = $line['tax_is_inclusive'] ? $gross : $gross + $tax;
            $lineDiscount = 0;
            $line['discount_cents'] = $lineDiscount;
            $line['tax_cents'] = $tax;
            $line['line_total_cents'] = $lineTotal;
            $line['quantity'] = $quantityMilli / 1000;
            unset($line['quantity_milli']);

            $subtotal += $lineSubtotal;
            $taxTotal += $tax;
            $total += $lineTotal;
        }
        unset($line);

        return [
            'subtotal_cents' => $subtotal,
            'discount_total_cents' => $discountTotal,
            'tax_total_cents' => $taxTotal,
            'total_cents' => $total,
            'lines' => $lines,
        ];
    }

    private static function roundHalfUp(int $numerator, int $denominator): int
    {
        return intdiv(($numerator * 2) + $denominator, $denominator * 2);
    }
}
