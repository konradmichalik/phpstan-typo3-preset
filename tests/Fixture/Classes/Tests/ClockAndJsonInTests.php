<?php

declare(strict_types=1);

namespace Fixture\Tests;

final class ClockAndJsonInTests
{
    /**
     * @return list<int|string|\DateTimeImmutable>
     */
    public function systemClockIsAllowed(): array
    {
        return [time(), date('Y-m-d'), new \DateTimeImmutable(), new \DateTimeImmutable('now')];
    }

    public function jsonWithoutFlagIsAllowed(string $json): mixed
    {
        return json_decode($json, true);
    }
}
