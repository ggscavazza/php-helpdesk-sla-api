<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\SlaPolicy;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class SlaPolicyTest extends TestCase
{
    public function testComputesDeadlinesAndEscalationTier(): void
    {
        $policy = new SlaPolicy();
        $opened = new DateTimeImmutable('2026-12-23T10:00:00+00:00');

        $ok = $policy->evaluate('CRITICAL', $opened, new DateTimeImmutable('2026-12-23T10:05:00+00:00'));
        self::assertFalse($ok['breached']);
        self::assertSame('NONE', $ok['escalation_level']);

        $breachedResponse = $policy->evaluate('CRITICAL', $opened, new DateTimeImmutable('2026-12-23T10:20:00+00:00'));
        self::assertTrue($breachedResponse['breached']);
        self::assertSame('L2_MANAGER', $breachedResponse['escalation_level']);

        $breachedResolution = $policy->evaluate('CRITICAL', $opened, new DateTimeImmutable('2026-12-23T13:00:00+00:00'));
        self::assertTrue($breachedResolution['breached']);
        self::assertSame('L3_DIRECTOR', $breachedResolution['escalation_level']);
    }
}
