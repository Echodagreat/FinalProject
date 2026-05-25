<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Membership;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // if tables are missing for fresh setup
        // just show empty report instead
        try {
            $memberReport = Member::withCount(['memberships', 'payments'])->get();

            // monthly payments
            $paymentReport = Payment::query()
                ->selectRaw('MONTH(payment_date) as month, YEAR(payment_date) as year, SUM(amount) as total')
                ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
                ->orderByDesc('year')
                ->orderByDesc('month')
                ->get();

            $totalRevenue = Payment::sum('amount');

            // money by day week month
            $revenueSummary = collect();

            // today money
            $revenueSummary = $revenueSummary->merge(
                Payment::query()
                    ->whereDate('payment_date', today())
                    ->selectRaw("DATE(payment_date) as period, SUM(amount) as total")
                    ->groupByRaw('DATE(payment_date)')
                    ->get()
            );

            // this week money
            $revenueSummary = $revenueSummary->merge(
                Payment::query()
                    ->whereBetween('payment_date', [
                        now()->startOfWeek()->toDateString(),
                        now()->endOfWeek()->toDateString(),
                    ])
                    ->selectRaw("CONCAT(YEAR(payment_date), '-W', WEEK(payment_date)) as period, SUM(amount) as total")
                    ->groupByRaw("CONCAT(YEAR(payment_date), '-W', WEEK(payment_date))")
                    ->get()
            );

            // latest monthly money
            $revenueSummary = $revenueSummary->merge(
                Payment::query()
                    ->selectRaw("CONCAT(YEAR(payment_date), '-', LPAD(MONTH(payment_date), 2, '0')) as period, SUM(amount) as total")
                    ->groupByRaw("CONCAT(YEAR(payment_date), '-', LPAD(MONTH(payment_date), 2, '0'))")
                    ->orderByRaw('MAX(YEAR(payment_date)) DESC, MAX(MONTH(payment_date)) DESC')
                    ->limit(6)
                    ->get()
            );

            // money per plan
            $membershipRevenue = \App\Models\Membership::query()
                ->selectRaw('plan as plan, SUM(amount) as total')
                ->join('payments', 'payments.member_id', '=', 'memberships.member_id')
                ->groupBy('plan')
                ->get();

            // trainer members and sessions
            $trainerReport = \App\Models\Trainer::query()
                ->selectRaw('trainers.id as trainer_id, trainers.first_name, trainers.last_name')
                ->leftJoin('trainer_member', 'trainer_member.trainer_id', '=', 'trainers.id')
                ->leftJoin('schedules', 'schedules.trainer_id', '=', 'trainers.id')
                ->selectRaw('COUNT(DISTINCT trainer_member.member_id) as assigned_members')
                ->selectRaw('COUNT(DISTINCT schedules.id) as sessions_completed')
                ->groupBy('trainers.id', 'trainers.first_name', 'trainers.last_name')
                ->get();

            return view('reports.index', compact(
                'memberReport',
                'paymentReport',
                'totalRevenue',
                'revenueSummary',
                'membershipRevenue',
                'trainerReport'
            ));
        } catch (\Throwable $e) {
            return view('reports.index', [
                'memberReport' => collect(),
                'paymentReport' => collect(),
                'totalRevenue' => 0,
                'revenueSummary' => collect(),
                'membershipRevenue' => collect(),
                'trainerReport' => collect(),
            ]);
        }
    }
}

