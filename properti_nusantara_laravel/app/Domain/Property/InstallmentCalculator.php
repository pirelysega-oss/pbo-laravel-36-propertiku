<?php

namespace App\Domain\Property;

use App\Exceptions\InvalidPropertyOperationException;

final class InstallmentCalculator
{
    public static function monthly(
        float $price,
        float $downPaymentPercent = 20,
        float $annualRate = 8,
        int $years = 15
    ): float {
        if ($price <= 0 || $years < 1 || $years > 35 || $downPaymentPercent < 0 || $downPaymentPercent >= 100 || $annualRate < 0) {
            throw new InvalidPropertyOperationException('Parameter simulasi cicilan tidak valid.');
        }

        $principal = $price * (1 - $downPaymentPercent / 100);
        $rate = $annualRate / 1200;
        $months = $years * 12;

        return $rate == 0 ? $principal / $months : $principal * $rate / (1 - pow(1 + $rate, -$months));
    }

    public static function simulate(
        float $price,
        float $downPaymentPercent = 20,
        float $annualRate = 8,
        int $years = 15
    ): array {
        $monthly = self::monthly($price, $downPaymentPercent, $annualRate, $years);
        $downPayment = $price * ($downPaymentPercent / 100);
        $principal = $price - $downPayment;
        $months = $years * 12;
        $totalPayment = $monthly * $months;
        $totalInterest = max(0, $totalPayment - $principal);

        return [
            'price' => $price,
            'down_payment_percent' => $downPaymentPercent,
            'down_payment' => round($downPayment, 2),
            'principal' => round($principal, 2),
            'annual_rate' => $annualRate,
            'years' => $years,
            'months' => $months,
            'monthly_installment' => round($monthly, 2),
            'total_payment' => round($totalPayment, 2),
            'total_interest' => round($totalInterest, 2),
        ];
    }
}
