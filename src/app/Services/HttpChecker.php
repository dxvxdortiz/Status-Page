<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HttpChecker
{
    public function check(string $url): array
    {
        $startedAt = microtime(true);

        try {
            $response = Http::timeout(10)
                ->connectTimeout(5)
                ->get($url);

            $responseTime = (int) round(
                (microtime(true) - $startedAt) * 1000
            );

            return [
                'successful' => $response->successful(),
                'status_code' => $response->status(),
                'response_time' => $responseTime,
                'error' => null,
            ];
        } catch (\Throwable $exception) {
            $responseTime = (int) round(
                (microtime(true) - $startedAt) * 1000
            );

            return [
                'successful' => false,
                'status_code' => null,
                'response_time' => $responseTime,
                'error' => $exception->getMessage(),
            ];
        }
    }
}