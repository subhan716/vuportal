<?php

namespace App\Services;

class PhoneNumbers
{
    /**
     * Numbers written one per line, as shown and as dialled when tapped.
     *
     * @return list<array{label: string, tel: string}>
     */
    public static function parse(string $lines): array
    {
        return array_map(fn (string $number): array => ['label' => $number, 'tel' => self::dialable($number)], TextLines::items($lines));
    }

    /**
     * A number without spaces, as it was written. Of a range such as "052 4598908-10" it is the first number.
     */
    public static function dialable(string $phone): string
    {
        return preg_replace('/[^\d+]/', '', preg_replace('/(\h*-\h*\d{1,3})+$/', '', trim($phone)));
    }

    /**
     * A number with its country code, the only form search engines understand. Visitors never see it.
     */
    public static function international(string $phone): string
    {
        return preg_replace('/^0(?!0)/', '+92', self::dialable($phone));
    }
}
