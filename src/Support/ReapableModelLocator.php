<?php

namespace Naviisml\Reaper\Support;

use Illuminate\Database\Eloquent\Model;
use Naviisml\Reaper\Concerns\IsReapable;
use Naviisml\Reaper\PurgeSoftDelete;
use ReflectionClass;

class ReapableModelLocator
{
    public static function all(): array
    {
        return collect(get_declared_classes())
            ->filter(fn ($class) =>
                is_subclass_of($class, Model::class)
            )
            ->filter(fn ($class) =>
                in_array(IsReapable::class, class_uses_recursive($class))
            )
            ->values()
            ->all();
    }
}
