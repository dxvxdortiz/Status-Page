<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Check extends Model
{
    protected $fillable = [
        'service_id',
        'successful',
        'status_code',
        'response_time',
        'error',
        'checked_at',
    ];

    protected $casts = [
        'successful' => 'boolean',
        'checked_at' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}