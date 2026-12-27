<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

use function uniqid;

class VerifyInfrastructureConnectivity
{
    /**
     * Handle the event.
     */
    public function handle(DiagnosingHealth $event): void
    {
        DB::getPdo();
        DB::select('SELECT 1');

        $key = 'probeـhealth_'.uniqid();
        Cache::put($key, true, 5);
        $retrieved = Cache::pull($key);
        Cache::forget($key);

        throw_unless(
            $retrieved === true,
            RuntimeException::class,
            'Cache unreachable'
        );
    }
}
