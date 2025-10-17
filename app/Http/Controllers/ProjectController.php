<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\User;
class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{

    $projects = Project::where('coord_id', auth()->id())->get();
    return view('coordinator.coordinatorDash', compact('projects'));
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
        'proj_name' => 'required',
        'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $imageName = time().'.'.$request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    $project = new Project;
    $project->proj_name = $request->proj_name;
    $project->image = $imageName;
    $project->coord_id = auth()->id();
    $project->save();

    return redirect('coordinator/coordinatorDash')->with('success', 'Project created successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
    $assignments = $project->assignments;
    $trainees = User::where('role', 'trainee')->get();
    return view('coordinator.assignments',compact('project', 'assignments', 'trainees'));
    }

    public function showForTrainee(Project $project)
    {
        $assignments = $project->assignments;
        $trainees = $project->trainees;
        return view('trainee.traineeTasks', compact('project', 'assignments', 'trainees'));
    }


    public function edit(Project $project)
    {
        return view('coordinator.edit.project_edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
{
    $request->validate([
        'proj_name' => 'required',
        'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $project->image = $imageName;
    }

    $project->proj_name = $request->proj_name;
    $project->save();

    return redirect('coordinator/coordinatorDash')->with('success', 'Project updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
{
    $project->trainees()->detach();
    $project->assignments()->delete();
    $project->delete();

    return redirect('coordinator/coordinatorDash')->with('success', 'Project deleted successfully.');
}

public function addTrainee(Request $request, Project $project)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
    ]);

    if ($project->trainees()->where('users.id', $request->user_id)->exists()) {
        session()->flash('error', 'Trainee is already in the project.');
        return back();
    }

    $project->trainees()->attach($request->user_id);

    return back()->with('success','Trainee added successfully.');
}

public function removeTrainee(Request $request, Project $project)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
    ]);

    $project->trainees()->detach($request->user_id);

    return back()->with('success','Trainee removed successfully.');
}
}
