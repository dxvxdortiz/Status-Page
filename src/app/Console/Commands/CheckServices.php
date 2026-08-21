<?php

namespace App\Console\Commands;

use App\Models\Check;
use App\Models\Service;
use App\Services\HttpChecker;
use Illuminate\Console\Command;

class CheckServices extends Command
{
    protected $signature = 'services:check';

    protected $description = 'Check the availability of enabled services';

    public function handle(HttpChecker $checker): int
    {
        $services = Service::where('enabled', true)->get();

        foreach ($services as $service) {
            $this->info("Checking {$service->name}...");

            if ($service->type !== 'http' || !$service->url) {
                $this->warn("Skipping {$service->name}: unsupported check type.");

                continue;
            }

            $result = $checker->check($service->url);

            Check::create([
                'service_id' => $service->id,
                'successful' => $result['successful'],
                'status_code' => $result['status_code'],
                'response_time' => $result['response_time'],
                'error' => $result['error'],
                'checked_at' => now(),
            ]);

            if ($result['successful']) {
                $service->consecutive_failures = 0;
                $service->consecutive_successes++;

                if ($service->consecutive_successes >= 3) {
                    $service->status = 'operational';
                }
            } else {
                $service->consecutive_successes = 0;
                $service->consecutive_failures++;

                if ($service->consecutive_failures >= 3) {
                    $service->status = 'major_outage';
                } else {
                    $service->status = 'degraded_performance';
                }
            }

            $service->last_checked_at = now();
            $service->save();

            if ($result['successful']) {
                $this->info(
                    "✓ {$service->name}: {$result['status_code']} ({$result['response_time']} ms)"
                );
            } else {
                $this->error(
                    "✗ {$service->name}: {$result['error']}"
                );
            }
        }

        return self::SUCCESS;
    }
}