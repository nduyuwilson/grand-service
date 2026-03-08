<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceProvider;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_providers' => ServiceProvider::count(),
            'active_providers' => ServiceProvider::active()->count(),
            'featured_providers' => ServiceProvider::featured()->count(),
            'team_members' => TeamMember::active()->count(),
            'total_users' => User::count(),
            'categories' => ServiceProvider::distinct()->pluck('category')->count(),
        ];

        $recent = ServiceProvider::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
