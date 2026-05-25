<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('member');
        if ($request->filter === 'today') {
            $query->whereDate('payment_date', today());
        } elseif ($request->filter === 'week') {
            $query->whereBetween('payment_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($request->filter === 'month') {
            $query->whereMonth('payment_date', now()->month);
        }
        $payments = $query->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }
    public function create()
    {
        $members = Member::orderBy('first_name')->get();
        return view('payments.create', compact('members'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'    => 'required|exists:members,id',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'method'       => 'required|in:cash,gcash,card',
            'notes'        => 'nullable|string',
        ]);
        Payment::create($validated);
        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }
    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }
}