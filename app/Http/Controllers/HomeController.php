<?php

namespace App\Http\Controllers;

use App\Models\ServiceProvider;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = ServiceProvider::active()->featured()->latest()->take(6)->get();
        $categories = ServiceProvider::active()->distinct()->pluck('category');
        $totalProviders = ServiceProvider::active()->count();

        return view('home', compact('featured', 'categories', 'totalProviders'));
    }

    public function about()
    {
        return view('about');
    }

    public function team()
    {
        $members = TeamMember::active()->get();
        return view('team', compact('members'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // In production, send email here
        return back()->with('success', 'Thank you! Your message has been received. We will get back to you shortly.');
    }

    public function providers(Request $request)
    {
        $query = ServiceProvider::active();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $providers = $query->orderByDesc('is_featured')->latest()->paginate(12);
        $categories = ServiceProvider::active()->distinct()->pluck('category');
        $locations = ServiceProvider::active()->distinct()->pluck('location');

        return view('providers.index', compact('providers', 'categories', 'locations'));
    }

    public function providerDetail(ServiceProvider $serviceProvider)
    {
        abort_if(!$serviceProvider->is_active, 404);
        return view('providers.show', compact('serviceProvider'));
    }
}
