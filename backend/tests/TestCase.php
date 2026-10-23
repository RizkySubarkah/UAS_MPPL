<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Pengaman mutlak: Memastikan tes tidak akan pernah menyentuh database kelurahan_digital
        if (config('database.connections.mysql.database') === 'kelurahan_digital') {
            throw new \Exception('BAHAYA: Pengujian otomatis terdeteksi mencoba mengakses database utama (kelurahan_digital)!');
        }
    }
}
