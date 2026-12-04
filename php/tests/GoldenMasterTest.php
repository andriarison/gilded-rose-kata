<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class GoldenMasterTest extends TestCase
{
    public function testInventoryMatchesTheRecordedOutput(): void
    {
        $this->assertStringEqualsFile(__DIR__ . '/resources/golden-master.txt', GoldenMaster::render());
    }
}
