<?php

namespace Naviisml\Reaper\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Naviisml\Reaper\Concerns\IsReapable;

class ReapableModel extends Model
{
    use SoftDeletes;
    use IsReapable;

    protected $table = 'reapables';
    protected $guarded = [];

    protected array $purge = [
        'or' => [
            ['column' => 'deleted_at', 'older_than' => '1m'],
            ['column' => 'updated_at', 'older_than' => '1y'],
        ],
    ];
}
