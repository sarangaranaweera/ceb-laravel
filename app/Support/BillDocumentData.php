<?php

namespace App\Support;

use App\Models\Bill;
use App\Models\User;

final class BillDocumentData
{
    /**
     * @return array<string, mixed>
     */
    public static function forBill(Bill $bill, ?string $printType = null): array
    {
        $bill->loadMissing(['lineItems', 'user']);

        $printType = self::normalizePrintType($printType);

        $printTitles = [
            'lv-line' => 'LV LINE MAINTENANCE/AUGMENTATION BILL',
            'new-service' => 'NEW SERVICE CONNECTION BILL',
        ];

        $printRowCount = 40;
        $printLines = $bill->lineItems->values();

        $dataRowHeight = '3.75mm';
        $totalRowHeight = (1.5 * (float) str_replace('mm', '', $dataRowHeight)).'mm';

        $splitRsCents = static function (float $amount): array {
            $amount = round($amount, 2);
            $rupees = (int) floor($amount);
            $cents = (int) round(($amount - $rupees) * 100);

            if ($cents === 100) {
                $rupees++;
                $cents = 0;
            }

            return [
                number_format($rupees, 0, '.', ','),
                str_pad((string) $cents, 2, '0', STR_PAD_LEFT),
            ];
        };

        $totalAmount = $bill->totalAmount();
        [$totalRs, $totalCents] = $splitRsCents($totalAmount);

        $logoPath = public_path(config('ceb.logo_path'));
        $logoFile = file_exists($logoPath)
            ? str_replace('\\', '/', (string) realpath($logoPath))
            : null;

        /** @var User $user */
        $user = $bill->user ?? request()->user();

        return [
            'bill' => $bill,
            'user' => $user,
            'printType' => $printType,
            'printTitle' => $printTitles[$printType],
            'printRowCount' => $printRowCount,
            'printLines' => $printLines,
            'dataRowHeight' => $dataRowHeight,
            'totalRowHeight' => $totalRowHeight,
            'splitRsCents' => $splitRsCents,
            'totalRs' => $totalRs,
            'totalCents' => $totalCents,
            'signatureYear' => now()->format('Y'),
            'receivedFmt' => $bill->date->format('Y / m / d'),
            'completedFmt' => $bill->complete_date->format('Y / m / d'),
            'logoFile' => $logoFile,
            'signatureSlots' => [
                ['Prepared by', 'Contractor'],
                ['Supervised by', 'Linesmen'],
                ['Recommended by', 'E.S (C.S.C)'],
                ['Check by', 'E.S (office)'],
                ['Payment Approved by', 'C.E (Matara)'],
            ],
        ];
    }

    public static function normalizePrintType(?string $printType): string
    {
        $printType = $printType ?? 'lv-line';

        if (! in_array($printType, ['lv-line', 'new-service'], true)) {
            return 'lv-line';
        }

        return $printType;
    }

    public static function downloadFilename(Bill $bill, string $printType): string
    {
        $slug = $printType === 'new-service' ? 'new-service' : 'lv-line';

        return sprintf('bill-%d-%s.pdf', $bill->id, $slug);
    }
}