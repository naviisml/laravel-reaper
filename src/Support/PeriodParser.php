<?php

namespace Naviisml\Reaper\Support;

use Carbon\CarbonInterval;
use InvalidArgumentException;

class PeriodParser
{
    public static function toInterval(string $period): CarbonInterval
    {
        if (! preg_match_all('/(\d+)([ymwdh])/', $period, $matches, PREG_SET_ORDER)) {
            throw new InvalidArgumentException("Invalid purge period: {$period}");
        }

        $parsedLength = array_sum(
            array_map(fn ($m) => strlen($m[0]), $matches)
        );

        if ($parsedLength !== strlen($period)) {
            throw new InvalidArgumentException("Invalid purge period: {$period}");
        }

        $interval = CarbonInterval::create(0);

        foreach ($matches as [, $value, $unit]) {
            match ($unit) {
                'y' => $interval->years  += (int) $value,
                'm' => $interval->months += (int) $value,
                'w' => $interval->weeks  += (int) $value,
                'd' => $interval->days   += (int) $value,
                'h' => $interval->hours  += (int) $value,
            };
        }

        return $interval;
    }
}
