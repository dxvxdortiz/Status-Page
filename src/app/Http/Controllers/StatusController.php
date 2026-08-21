<?php

namespace App\Http\Controllers;

use App\Models\Service;

class StatusController extends Controller
{
    public function index()
    {
        $services = Service::where('enabled', true)
            ->orderBy('id')
            ->get();

        return view('status.index', [
            'services' => $services,
        ]);
    }
}