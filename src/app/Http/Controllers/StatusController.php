<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Service;

class StatusController extends Controller
{
    public function index()
    {
        $services = Service::where('enabled', true)
            ->orderBy('id')
            ->get();

        $incidents = Incident::with('service')
            ->latest('started_at')
            ->get();

        return view('status.index', [
            'services' => $services,
            'incidents' => $incidents,
        ]);
    }
}