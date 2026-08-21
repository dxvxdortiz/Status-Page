<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Incident;

class Service extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'url',
        'enabled',
        'status',
        'consecutive_failures',
        'consecutive_successes',
        'last_checked_at',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'consecutive_failures' => 'integer',
        'consecutive_successes' => 'integer',
        'last_checked_at' => 'datetime',
    ];

    public function checks(): HasMany
    {
        return $this->hasMany(Check::class);
    }

    public function uptime(int $hours): float
    {
        $since = now()->subHours($hours);

        $checks = $this->checks()
            ->where('checked_at', '>=', $since)
            ->get();

        if ($checks->isEmpty()) {
            return 100.0;
        }

        $successful = $checks->where('successful', true)->count();

        return round(($successful / $checks->count()) * 100, 2);
    }
    public function incidents(): HasMany
{
    return $this->hasMany(Incident::class);
}
}