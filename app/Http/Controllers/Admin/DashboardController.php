<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'        => Product::count(),
            'active_products' => Product::where('active', true)->count(),
            'services'        => Service::count(),
            'active_services' => Service::where('active', true)->count(),
            'inquiries'       => ContactInquiry::count(),
            'unread'          => ContactInquiry::whereNull('read_at')->count(),
            'users'           => User::count(),
            'admins'          => User::where('is_admin', true)->count(),
        ];

        $recentInquiries = ContactInquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}
