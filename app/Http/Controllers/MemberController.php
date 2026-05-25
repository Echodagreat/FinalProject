<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Membership;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('activeMembership');
        if ($request->search) {
            $query->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }
        $members = $query->latest()->paginate(10);
        return view('members.index', compact('members'));
    }
    public function create()
    {
        return view('members.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:members',
            'phone'      => 'nullable|string',
            'address'    => 'nullable|string',
            'birthdate'  => 'nullable|date',
            'gender'     => 'nullable|in:male,female,other',
            'plan'       => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
        ]);
        $member = Member::create($validated);
        Membership::create([
            'member_id'  => $member->id,
            'plan'       => $validated['plan'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'status'     => 'active',
        ]);
        return redirect()->route('members.index')->with('success', 'Member added successfully.');
    }
    public function show(Member $member)
    {
        $member->load('memberships', 'payments', 'trainers');
        return view('members.show', compact('member'));
    }
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:members,email,' . $member->id,
            'phone'      => 'nullable|string',
            'address'    => 'nullable|string',
            'birthdate'  => 'nullable|date',
            'gender'     => 'nullable|in:male,female,other',
        ]);
        $member->update($validated);
        return redirect()->route('members.index')->with('success', 'Member updated.');
    }
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted.');
    }
}