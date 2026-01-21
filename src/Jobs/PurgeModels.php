<?php

namespace Naviisml\Reaper\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Naviisml\Reaper\Concerns\IsReapable;
use Naviisml\Reaper\Support\PurgeConditionApplier;
use Naviisml\Reaper\Support\ReapableModelLocator;

class PurgeModels implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        foreach (ReapableModelLocator::all() as $modelClass) {
            /** @var Model&IsReapable $model */
            $model = new $modelClass;

            $query = $modelClass::query();

            PurgeConditionApplier::apply(
                $query,
                $model->getPurgeDefinition()
            );

            $query->chunkById(100, function ($records) {
                foreach ($records as $record) {
                    // deleted_at attribute missing (not selected / not present)
                    if (! array_key_exists('deleted_at', $record->getAttributes())) {
                        $record->delete();
                        continue;
                    }

                    // deleted_at exists but not yet set → soft delete
                    if ($record->deleted_at === null) {
                        $record->delete();
                        continue;
                    }

                    // deleted_at exists and is set → force delete
                    $record->forceDelete();
                }
            });
        }
    }
}
