<?php

namespace App\Support;

/**
 * Phone number formats used across the shop and the customer accounts.
 */
final class Phone
{
    // Any country, but the country code is mandatory (E.164: + then 8 to 15 digits),
    // so WhatsApp can reach the customer wherever they are.
    public const INTERNATIONAL_RULE = 'regex:/^\+[1-9][0-9]{7,14}$/';

    // Orange Money payer number: always a Burkina Faso number, 8 digits once +226 is removed.
    public const BURKINA_RULE = 'regex:/^[0-9]{8}$/';
    public const BURKINA_COUNTRY_CODE = '+226';

    public static function internationalMessage(): string
    {
        return __('Saisissez le numéro avec l\'indicatif du pays, par exemple +226 70 00 00 00 ou +33 6 12 34 56 78.');
    }

    /**
     * Strip spaces, dots, dashes and parentheses, and turn a leading 00 into +
     * ("00 33 6 12…" → "+33612…").
     */
    public static function normalize(string $phone): string
    {
        $phone = preg_replace('/[\s.\-()]/', '', trim($phone));

        return str_starts_with($phone, '00') ? '+' . substr($phone, 2) : $phone;
    }

    /**
     * "+226 70 00 00 00", "0022670000000", "22670000000" or "70 00 00 00" → "70000000".
     */
    public static function toBurkinaLocal(string $phone): string
    {
        $phone = self::normalize($phone);

        if (str_starts_with($phone, self::BURKINA_COUNTRY_CODE)) {
            return substr($phone, strlen(self::BURKINA_COUNTRY_CODE));
        }

        return strlen($phone) === 11 && str_starts_with($phone, '226') ? substr($phone, 3) : $phone;
    }
}
