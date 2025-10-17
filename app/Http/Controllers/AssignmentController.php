<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = Assignment::where('coord_id', auth()->id())->get();
        return view('coordinator.coordinatorDash', compact('assignments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'assignment_name' => 'required',
            'description' => 'required',
            'due_date' => 'required',
            'proj_id' => 'required|exists:projects,proj_id',
        ]);

        $assignment = new Assignment;
        $assignment->assignment_name = $request->assignment_name;
        $assignment->description = $request->description;
        $assignment->due_date = $request->due_date;
        $assignment->proj_id = $request->proj_id;
        $assignment->coord_id = auth()->id();
        $assignment->save();

        return back()->with('success','Assignment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assignment $assignment)
    {
    $submittedTasks = $assignment->submittedTasks;
    $trainees = $assignment->project->trainees;
    return view('trainee.submition', compact('assignment', 'submittedTasks', 'trainees'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assignment $assignment)
{
    return view('coordinator.edit.assignment_edit', compact('assignment'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Assignment $assignment)
    {
        $request->validate([
            'assignment_name' => 'required',
            'description' => 'required',
            'due_date' => 'required',
        ]);

        $assignment->assignment_name = $request->assignment_name;
        $assignment->description = $request->description;
        $assignment->due_date = $request->due_date;
        $assignment->save();

        return redirect()->route('projects.show', $assignment->proj_id)->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assignment $assignment)
{
    $assignment->delete();
    return redirect()->route('projects.show', $assignment->proj_id)->with('success', 'Assignment deleted successfully.');
}

public function showForCoordinator(Assignment $assignment)
{
    $submittedTasks = $assignment->submittedTasks;
    return view('coordinator.uploaded', compact('assignment', 'submittedTasks'));
}
}
