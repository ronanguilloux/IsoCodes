<?php

namespace IsoCodes;

/**
 * @deprecated since 2.5.0, use Utils::luhnForGTIN() and Utils::unDecorate()
 */
abstract class Luhn
{
    /**
     * @deprecated since 2.5.0, use Utils::luhnForGTIN()
     *
     * @param string $luhn
     * @param int    $length
     * @param bool   $unDecorate
     * @param array  $hyphens
     */
    public static function check($luhn, $length, $unDecorate = true, $hyphens = []): bool
    {
        return Utils::luhnForGTIN($luhn, (int) $length, $unDecorate, $hyphens);
    }

    /**
     * @deprecated since 2.5.0, use Utils::unDecorate()
     *
     * @param string $luhn
     * @param array  $hyphens
     */
    public static function unDecorate($luhn, $hyphens = []): string
    {
        return Utils::unDecorate($luhn, $hyphens);
    }
}
