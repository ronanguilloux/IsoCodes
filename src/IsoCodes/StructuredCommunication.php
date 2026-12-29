<?php

namespace IsoCodes;

/**
 * Class StructuredCommunication.
 */
class StructuredCommunication implements IsoCodeInterface
{
    /**
     * @param string $structure
     *
     * @return bool
     */
    public static function validate($structure)
    {
        $structure = (string) $structure;
        if (12 !== strlen($structure)
        ) {
            return false;
        }

        $sequences = substr($structure, 0, 10);
        $key = substr($structure, -2);
        $control = $sequences % 97;
        if (0 === $control) {
            $control = 97;
        }
        $control = sprintf('%02d', $control);

        return $key === $control;
    }
}
