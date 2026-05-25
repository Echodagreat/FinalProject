<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Membership;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers       = Member::count();
        $activeMemberships  = Membership::where('status', 'active')->count();
        $expiredMemberships = Membership::where('status', 'expired')->count();
        $todayRevenue       = Payment::whereDate('payment_date', today())->sum('amount');
        $monthRevenue       = Payment::whereMonth('payment_date', now()->month)->sum('amount');
        $recentPayments     = Payment::with('member')->latest()->take(5)->get();
        return view('dashboard', compact(
            'totalMembers', 'activeMemberships', 'expiredMemberships',
            'todayRevenue', 'monthRevenue', 'recentPayments'
        ));
    }
}