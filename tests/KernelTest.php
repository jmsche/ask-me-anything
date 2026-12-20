<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class KernelTest extends KernelTestCase
{
    public function testIconAliasesParameterMatchesUxIconsConfiguration(): void
    {
        $iconAliases = self::getContainer()->getParameter('app.icon_aliases');

        self::assertIsArray($iconAliases);
        self::assertContains('wifi', $iconAliases);
        self::assertContains('firefox', $iconAliases);
        self::assertNotContains('fa7-solid:wifi', $iconAliases);
    }
}
