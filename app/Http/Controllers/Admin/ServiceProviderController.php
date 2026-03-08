<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class ServiceProviderController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceProvider::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $providers = $query->latest()->paginate(15)->withQueryString();
        $categories = ServiceProvider::distinct()->pluck('category');

        return view('admin.providers.index', compact('providers', 'categories'));
    }

    public function create()
    {
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'location'     => 'required|string|max:255',
            'address'      => 'nullable|string|max:500',
            'description'  => 'required|string',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'website'      => 'nullable|url|max:255',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'working_days' => 'nullable|array',
            'is_active'    => 'boolean',
            'is_featured'  => 'boolean',
            'rating'       => 'nullable|integer|min:0|max:5',
        ]);

        $validated['is_active']   = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        ServiceProvider::create($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider created successfully!');
    }

    public function edit(ServiceProvider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, ServiceProvider $provider)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'location'     => 'required|string|max:255',
            'address'      => 'nullable|string|max:500',
            'description'  => 'required|string',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'website'      => 'nullable|url|max:255',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'working_days' => 'nullable|array',
            'is_active'    => 'boolean',
            'is_featured'  => 'boolean',
            'rating'       => 'nullable|integer|min:0|max:5',
        ]);

        $validated['is_active']   = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        $provider->update($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider updated successfully!');
    }

    public function destroy(ServiceProvider $provider)
    {
        $provider->delete();
        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider deleted.');
    }
}
