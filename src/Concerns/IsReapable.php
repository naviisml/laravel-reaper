<?php

namespace Naviisml\Reaper\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;

trait IsReapable
{
    public function getPurgeDefinition(): array
    {
        if (property_exists($this, 'purge')) {
            return $this->purge;
        }

        if (property_exists($this, 'periods')) {
            return [
                'and' => collect($this->periods)
                    ->map(fn ($p, $c) => [
                        'column' => $c,
                        'older_than' => $p,
                    ])
                    ->values()
                    ->all(),
            ];
        }

        if (property_exists($this, 'period')) {
            return [
                'and' => [
                    [
                        'column' => 'deleted_at',
                        'older_than' => $this->period,
                    ],
                ],
            ];
        }

        throw new \RuntimeException(static::class.' must define $purge, $periods or $period');
    }
}