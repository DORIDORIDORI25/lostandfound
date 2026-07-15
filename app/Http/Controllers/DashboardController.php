<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\MatchResult;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $lostItems = LostItem::where('user_id', auth()->id())
            ->latest()->paginate(10);
        $totalReports = $lostItems->total();
        $totalMatched = LostItem::where('user_id', auth()->id())->where('status', 'matched')->count();
        $totalPending = LostItem::where('user_id', auth()->id())->where('status', 'pending')->count();
        $totalVerified = LostItem::where('user_id', auth()->id())->where('status', 'verified')->count();

        return view('user.dashboard', compact('lostItems', 'totalReports', 'totalMatched', 'totalPending', 'totalVerified'));
    }

    public function adminDashboard()
    {
        $totalReports = LostItem::count();
        $totalFound = FoundItem::count();
        $totalLost = LostItem::where('status', '!=', 'claimed')->count();
        $totalMatches = MatchResult::count();
        $recentReports = LostItem::with('user')->latest()->limit(5)->get();
        $recentMatches = MatchResult::with(['lostItem', 'foundItem'])->latest()->limit(5)->get();

        $pendingReports = LostItem::where('status', 'pending')->count();
        $verifiedReports = LostItem::where('status', 'verified')->count();
        $matchedReports = LostItem::where('status', 'matched')->count();

        $categories = LostItem::selectRaw('category, count(*) as count')->groupBy('category')->pluck('count', 'category');

        return view('admin.dashboard', compact(
            'totalReports', 'totalFound', 'totalLost', 'totalMatches',
            'recentReports', 'recentMatches',
            'pendingReports', 'verifiedReports', 'matchedReports', 'categories'
        ));
    }

    public function superadminDashboard()
    {
        $totalReports = LostItem::count();
        $totalFound = FoundItem::count();
        $totalLost = LostItem::where('status', '!=', 'claimed')->count();
        $totalMatches = MatchResult::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();
        $recentActivity = ActivityLog::with('user')->latest()->limit(10)->get();

        $categories = LostItem::selectRaw('category, count(*) as count')->groupBy('category')->pluck('count', 'category');

        return view('superadmin.dashboard', compact(
            'totalReports', 'totalFound', 'totalLost', 'totalMatches',
            'totalUsers', 'totalAdmins', 'totalSuperAdmins',
            'recentActivity', 'categories'
        ));
    }
}
