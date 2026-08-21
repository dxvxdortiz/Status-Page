<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('id')->get();

        return view('admin.index', [
            'services' => $services,
        ]);
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->enabled = ! $service->enabled;
        $service->save();

        return redirect()->route('admin');
    }
}