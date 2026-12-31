<?php

namespace IsoCodes;

/**
 * Class Ismn for International Standard Music Number or ISMN (ISO 10957)
 * From 1 January 2008 the ISMN was defined as a thirteen digit identifier beginning 979-0 where the zero replaced M
 * in the old-style number. The resulting number is identical with its EAN-13 number as encoded in the item's barcode.
 *
 * @see https://en.wikipedia.org/wiki/International_Standard_Music_Number
 * @see http://www.ismn-international.org/
 * @see http://www.ismn-international.org/whatis.html
 * @see https://en.wikipedia.org/wiki/International_Article_Number_(EAN)
 */
class Ismn extends Gtin13 implements IsoCodeInterface
{
    /**
     * @return bool
     */
    public static function validate($ean13)
    {
        if (! str_starts_with(self::unDecorate($ean13), '9790')) {
            return false;
        }

        return parent::check($ean13, 13);
    }
}
