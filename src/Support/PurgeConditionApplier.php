<?php

namespace Naviisml\Reaper\Support;

use Illuminate\Database\Eloquent\Builder;

class PurgeConditionApplier
{
    public static function apply(Builder $query, array $definition): void
    {
        if (isset($definition['and'])) {
            $query->where(fn ($q) =>
            collect($definition['and'])->each(
                fn ($cond) => self::applyCondition($q, $cond)
            )
            );
            return;
        }

        if (isset($definition['or'])) {
            $query->where(fn ($q) =>
            collect($definition['or'])->each(
                fn ($cond) => $q->orWhere(
                    fn ($qq) => self::applyCondition($qq, $cond)
                )
            )
            );
            return;
        }

        throw new \InvalidArgumentException('Invalid purge definition');
    }

    protected static function applyCondition(Builder $query, mixed $condition): void
    {
        // Closure
        if ($condition instanceof \Closure) {
            $condition($query);
            return;
        }

        // Condition class
        if (is_string($condition) && class_exists($condition)) {
            app($condition)->apply($query);
            return;
        }

        // Nested group
        if (isset($condition['and']) || isset($condition['or'])) {
            self::apply($query, $condition);
            return;
        }

        // Column + period
        $interval = PeriodParser::toInterval($condition['older_than']);
        $query->where(
            $condition['column'],
            '<=',
            now()->sub($interval)
        );
    }
}
