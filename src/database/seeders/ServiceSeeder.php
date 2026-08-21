<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::updateOrCreate(
            ['slug' => 'website'],
            [
                'name' => 'Website',
                'description' => 'Main DXVXD website',
                'type' => 'http',
                'url' => 'https://dxvxd.es',
                'enabled' => true,
                'status' => 'operational',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'fichar'],
            [
                'name' => 'Fichar',
                'description' => 'DXVXD time tracking application',
                'type' => 'http',
                'url' => 'https://fichar.dxvxd.es',
                'enabled' => true,
                'status' => 'operational',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'mail'],
            [
                'name' => 'Mail',
                'description' => 'DXVXD mail services',
                'type' => 'http',
                'url' => 'https://mail.dxvxd.es',
                'enabled' => true,
                'status' => 'operational',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'dns'],
            [
                'name' => 'DNS',
                'description' => 'DXVXD DNS services',
                'type' => 'dns',
                'url' => null,
                'enabled' => true,
                'status' => 'operational',
            ]
        );
    }
}