<?php

use Naviisml\Reaper\Support\PurgeConditionApplier;
use Naviisml\Reaper\Tests\Fixtures\Models\ReapableModel;

it('applies OR conditions correctly', function () {
    ReapableModel::insert([
        ['updated_at' => now()->subYears(2), 'deleted_at' => null],
        ['updated_at' => now(), 'deleted_at' => null],
    ]);

    $query = ReapableModel::query();

    PurgeConditionApplier::apply($query, [
        'or' => [
            ['column' => 'updated_at', 'older_than' => '1y'],
        ],
    ]);

    expect($query->count())->toBe(1);
});
