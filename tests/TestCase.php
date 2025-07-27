<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'mysql-test']);

        DB::delete('delete from users');
        DB::delete('delete from forms');
        DB::delete('delete from questions');
        DB::delete('delete from choices');
        DB::delete('delete from responses');
        DB::delete('delete from answers');
    }
}
