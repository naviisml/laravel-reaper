<?php

use Naviisml\Reaper\Jobs\PurgeModels;
use Naviisml\Reaper\Tests\Fixtures\Models\ReapableModel;

it('soft deletes records when deleted_at is null', function () {
    $record = ReapableModel::create([
        'updated_at' => now()->subYears(2),
    ]);

    (new PurgeModels)->handle();

    expect(ReapableModel::withTrashed()->first()->deleted_at)
        ->not->toBeNull();
});

it('force deletes records when deleted_at is set', function () {
    $record = ReapableModel::create([
        'updated_at' => now()->subYears(2),
    ]);

    $record->delete(); // soft delete first
    $record->update(['deleted_at' => now()->subMonths(2)]);

    (new PurgeModels)->handle();

    expect(ReapableModel::withTrashed()->count())->toBe(0);
});
