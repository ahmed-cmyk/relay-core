<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class VerifyInfrastructureConnectivity
{
    /**
     * Handle the event.
     */
    public function handle(DiagnosingHealth $event): void
    {
        DB::getPdo();
        DB::select('SELECT 1');

        $key = 'probeـhealth_'.Str::random(8);
        Cache::put($key, true, 5);
        throw_unless(
            Cache::pull($key) === true,
            RuntimeException::class,
            'Cache unreachable'
        );
    }
}
