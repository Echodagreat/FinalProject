<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Trainer;
use App\Models\Member;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('trainer', 'member')
            ->whereDate('schedule_date', '>=', today())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(10);
        return view('schedules.index', compact('schedules'));
    }
    public function create()
    {
        $trainers = Trainer::orderBy('first_name')->get();
        $members  = Member::orderBy('first_name')->get();
        return view('schedules.create', compact('trainers', 'members'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trainer_id'    => 'required|exists:trainers,id',
            'member_id'     => 'nullable|exists:members,id',
            'title'         => 'required|string|max:255',
            'schedule_date' => 'required|date',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'notes'         => 'nullable|string',
        ]);
        // check same time schedule
        $conflict = Schedule::where('trainer_id', $validated['trainer_id'])
            ->where('schedule_date', $validated['schedule_date'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })->exists();
        if ($conflict) {
            return back()->withErrors(['start_time' => 'This trainer has a conflicting schedule.'])->withInput();
        }
        Schedule::create($validated);
        return redirect()->route('schedules.index')->with('success', 'Schedule created.');
    }
    public function edit(Schedule $schedule)
    {
        $trainers = Trainer::orderBy('first_name')->get();
        $members  = Member::orderBy('first_name')->get();
        return view('schedules.edit', compact('schedule', 'trainers', 'members'));
    }
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'trainer_id'    => 'required|exists:trainers,id',
            'member_id'     => 'nullable|exists:members,id',
            'title'         => 'required|string|max:255',
            'schedule_date' => 'required|date',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'notes'         => 'nullable|string',
        ]);
        $schedule->update($validated);
        return redirect()->route('schedules.index')->with('success', 'Schedule updated.');
    }
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Schedule deleted.');
    }
}