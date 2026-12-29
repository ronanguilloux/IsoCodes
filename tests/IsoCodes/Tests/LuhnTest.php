<?php

namespace IsoCodes\Tests;

use IsoCodes\Luhn;
use PHPUnit\Framework\TestCase;

/**
 * Deprecated Luhn class, kept as a redirect to Utils since 2.5.0.
 */
class LuhnTest extends TestCase
{
    public function testCheck(): void
    {
        $this->assertTrue(Luhn::check('9780306406157', 13, false));
        $this->assertTrue(Luhn::check('978-0-306-40615-7', 13, true, ['-']));
        $this->assertFalse(Luhn::check('9780306406158', 13, false));
        $this->assertFalse(Luhn::check('978030640615', 13, false));
    }

    public function testUnDecorate(): void
    {
        $this->assertSame('9780306406157', Luhn::unDecorate('978-0-306-40615-7', ['-']));
    }
}
