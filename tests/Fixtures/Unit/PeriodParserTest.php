<?php

use Naviisml\Reaper\Support\PeriodParser;

it('parses composite periods', function () {
    $interval = PeriodParser::toInterval('3w10d1h');

    expect($interval->weeks)->toBe(3)
        ->and($interval->days)->toBe(10)
        ->and($interval->hours)->toBe(1);
});

it('throws on invalid period', function () {
    PeriodParser::toInterval('3x');
})->throws(InvalidArgumentException::class);
