<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class CronEndpointTest extends TestCase
{
    public function test_cron_endpoint_rejects_missing_or_wrong_token(): void
    {
        config(['app.cron_secret' => 'rahasia']);

        $this->get('/cron/run')->assertForbidden();
        $this->get('/cron/run?token=salah')->assertForbidden();
    }

    public function test_cron_endpoint_rejects_when_secret_is_not_configured(): void
    {
        config(['app.cron_secret' => null]);

        $this->get('/cron/run?token=')->assertForbidden();
    }

    public function test_cron_endpoint_runs_scheduler_with_valid_token(): void
    {
        $this->travelTo(Carbon::parse('2026-11-28 10:07:00'));

        config(['app.cron_secret' => 'rahasia']);

        $this->get('/cron/run?token=rahasia')->assertNoContent();
    }
}
