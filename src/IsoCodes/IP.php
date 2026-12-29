<?php

namespace IsoCodes;

/**
 * @deprecated since 2.5.0, use IPv4 or IPv6
 *
 * @SuppressWarnings(PHPMD.ShortClassName)
 */
class IP implements IsoCodeInterface
{
    /**
     * @deprecated since 2.5.0, use IPv4::validate()
     *
     * @param string $ipv4
     *
     * @return bool
     */
    public static function validate($ipv4)
    {
        return IPv4::validate($ipv4);
    }

    /**
     * @deprecated since 2.5.0, use IPv6::validate()
     *
     * @param string $ipv6
     *
     * @return bool
     */
    public static function validateIPV6($ipv6)
    {
        return IPv6::validate($ipv6);
    }
}
