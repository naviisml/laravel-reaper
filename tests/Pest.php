<?php

use Naviisml\Reaper\Tests\TestCase;

beforeEach(function () {
    Schema::create('reapables', function ($table) {
        $table->id();
        $table->timestamp('updated_at')->nullable();
        $table->timestamp('deleted_at')->nullable();
    });
});

uses(TestCase::class)->in('Feature', 'Unit');
