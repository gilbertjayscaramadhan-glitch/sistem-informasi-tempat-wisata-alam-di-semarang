<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Review;
use App\Models\Tourism;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'tourismCount' => Tourism::count(),
            'categoryCount' => Category::count(),
            'reviewCount' => Review::count(),
            'pendingReviewCount' => Review::where('is_approved', false)->count(),
            'visitorCount' => User::where('role', 'visitor')->count(),
            'recentReviews' => Review::with(['user', 'tourism'])->latest()->take(6)->get(),
        ]);
    }
}
