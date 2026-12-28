<?php

namespace App\Support;

class IndianCurrencyWords
{
    private const ONES = [
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
        18 => 'Eighteen', 19 => 'Nineteen',
    ];

    private const TENS = [
        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
    ];

    public static function format(float $amount): string
    {
        $rounded = round(max(0, $amount), 2);
        $rupees = (int) floor($rounded);
        $paise = (int) round(($rounded - $rupees) * 100);

        $rupeeWords = $rupees === 0 ? 'Zero' : self::convertIndian($rupees);

        if ($paise > 0) {
            return 'INR ' . $rupeeWords . ' and ' . self::convertBelowThousand($paise) . ' Paise Only';
        }

        return 'INR ' . $rupeeWords . ' Only';
    }

    private static function convertIndian(int $number): string
    {
        $parts = [];

        $crores = intdiv($number, 10000000);
        $number %= 10000000;
        if ($crores > 0) {
            $parts[] = self::convertIndian($crores) . ' Crore';
        }

        $lakhs = intdiv($number, 100000);
        $number %= 100000;
        if ($lakhs > 0) {
            $parts[] = self::convertBelowThousand($lakhs) . ' Lakh';
        }

        $thousands = intdiv($number, 1000);
        $number %= 1000;
        if ($thousands > 0) {
            $parts[] = self::convertBelowThousand($thousands) . ' Thousand';
        }

        if ($number > 0) {
            $parts[] = self::convertBelowThousand($number);
        }

        return trim(implode(' ', $parts));
    }

    private static function convertBelowThousand(int $number): string
    {
        $parts = [];

        $hundreds = intdiv($number, 100);
        $remainder = $number % 100;

        if ($hundreds > 0) {
            $parts[] = self::ONES[$hundreds] . ' Hundred';
        }

        if ($remainder > 0) {
            if ($remainder < 20) {
                $parts[] = self::ONES[$remainder];
            } else {
                $tens = intdiv($remainder, 10);
                $ones = $remainder % 10;
                $parts[] = trim(self::TENS[$tens] . ($ones > 0 ? ' ' . self::ONES[$ones] : ''));
            }
        }

        return trim(implode(' ', $parts));
    }
}
