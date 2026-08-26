<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
    public function destroy(Service $service): RedirectResponse
    {
    $service->delete();

    return redirect()
        ->route('admin')
        ->with('success', 'Servicio eliminado correctamente.');
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'url' => ['required', 'url', 'max:255'],
        'description' => ['nullable', 'string'],
    ]);

    Service::create([
        'name' => $validated['name'],
        'slug' => Str::slug($validated['name']),
        'description' => $validated['description'] ?? null,
        'type' => 'http',
        'url' => $validated['url'],
        'enabled' => true,
        'status' => 'operational',
        'consecutive_failures' => 0,
        'consecutive_successes' => 0,
        'last_checked_at' => null,
    ]);

    return redirect()
        ->route('admin')
        ->with('success', 'Servicio añadido correctamente.');
}

    public function toggle(Service $service): RedirectResponse
    {
        $service->enabled = ! $service->enabled;
        $service->save();

        return redirect()->route('admin');
    }
}