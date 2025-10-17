<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\submitted_task;
use Illuminate\Http\Request;

class SubmittedTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $submittedTasks = submitted_task::where('trainee_id', auth()->id())->get();
        return view('trainee.submitted_tasks', compact('submittedTasks'));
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
    public function store(Request $request, Assignment $assignment)
    {
    $request->validate([
        'task_name' => 'required',
        'filetask' => 'required|file',
    ]);

    $filePath = $request->filetask->storePublicly('submitted_tasks', 'public');

    $submittedTask = new submitted_task;
    $submittedTask->trainee_id = auth()->id();
    $submittedTask->task_name = $request->task_name;
    $submittedTask->file_path = $filePath;
    $submittedTask->assignment_id = $assignment->assignment_id;
    $submittedTask->save();

    return back()->with('success', 'Task submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(submitted_task $submitted_task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(submitted_task $submittedTask)
    {
    return view('trainee.edit.editSubmitted', compact('submittedTask'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, submitted_task $submittedTask)
    {
    $request->validate([
        'task_name' => 'required',
        'filetask' => 'sometimes|file',
    ]);

    $submittedTask->task_name = $request->task_name;

    if ($request->hasFile('filetask')) {
        $filePath = $request->filetask->storePublicly('submitted_tasks', 'public');
        $submittedTask->file_path = $filePath;
    }

    $submittedTask->save();

    return back()->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(submitted_task $submittedTask)
{
    $submittedTask->delete();

    return back()->with('success', 'Task deleted successfully.');
}
}
