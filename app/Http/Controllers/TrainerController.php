<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\Member;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index()
    {
        $trainers = Trainer::withCount('members')->latest()->paginate(10);
        return view('trainers.index', compact('trainers'));
    }
    public function create()
    {
        return view('trainers.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:trainers',
            'phone'      => 'nullable|string',
            'specialty'  => 'nullable|string',
        ]);
        Trainer::create($validated);
        return redirect()->route('trainers.index')->with('success', 'Trainer added.');
    }
    public function show(Trainer $trainer)
    {
        $trainer->load('members', 'schedules');
        $members = Member::orderBy('first_name')->get();
        return view('trainers.show', compact('trainer', 'members'));
    }
    public function edit(Trainer $trainer)
    {
        return view('trainers.edit', compact('trainer'));
    }
    public function update(Request $request, Trainer $trainer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:trainers,email,' . $trainer->id,
            'phone'      => 'nullable|string',
            'specialty'  => 'nullable|string',
        ]);
        $trainer->update($validated);
        return redirect()->route('trainers.index')->with('success', 'Trainer updated.');
    }
    public function destroy(Trainer $trainer)
    {
        $trainer->delete();
        return redirect()->route('trainers.index')->with('success', 'Trainer deleted.');
    }
    public function assignMember(Request $request, Trainer $trainer)
    {
        $request->validate(['member_id' => 'required|exists:members,id']);
        $trainer->members()->syncWithoutDetaching([$request->member_id]);
        return back()->with('success', 'Member assigned to trainer.');
    }
}