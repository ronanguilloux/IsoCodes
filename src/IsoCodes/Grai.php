<?php

namespace IsoCodes;

/**
 * Class Grai for Global Returnable Asset Identifier, from GS1
 * Used for the management of reusable transport items, transport equipment, and tools.
 *
 * @see http://www.gs1.org/grai
 * @see http://www.gs1.org/docs/idkeys/GS1_GRAI_Executive_Summary.pdf
 * @see https://en.wikipedia.org/wiki/Global_Returnable_Asset_Identifier
 */
class Grai extends Gtin13 implements IsoCodeInterface
{
    /**
     * @return bool
     */
    public static function validate($grai)
    {
        $grai = (string) $grai;
        if (strlen($grai) < 13) {
            return false;
        }
        $grai = self::unDecorate($grai);
        if (0 !== (int) $grai[0]) {
            return false;
        }
        $grai = substr($grai, 1, strlen($grai) - 1);
        if (strlen($grai) > 29) {
            return false;
        }
        $gtin13 = substr($grai, 0, 13);
        $serial = substr($grai, 13);
        if ('' !== $serial && ! ctype_alnum($serial)) {
            return false;
        }

        return parent::check($gtin13, 13); // optional serial component not to be checked
    }
}
