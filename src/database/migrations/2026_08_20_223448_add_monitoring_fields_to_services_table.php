<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('consecutive_failures')
                ->default(0);

            $table->unsignedInteger('consecutive_successes')
                ->default(0);

            $table->timestamp('last_checked_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'consecutive_failures',
                'consecutive_successes',
                'last_checked_at',
            ]);
        });
    }
};
