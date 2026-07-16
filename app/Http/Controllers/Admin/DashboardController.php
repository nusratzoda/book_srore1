<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Purchase;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books' => Book::count(),
            'users' => User::where('is_admin', false)->count(),
            'purchases' => Purchase::count(),
            'revenue' => Purchase::sum('price_paid'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
