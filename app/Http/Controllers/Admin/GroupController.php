<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Project;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = Group::all();
        return view('backend.admin.group.inbox', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::all();
        $supervisors = Supervisor::all();
        return view('backend.admin.group.create', compact('projects', 'supervisors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        Group::create([
            'project_id' => $request->project_id,
            'supervisor_id' => $request->supervisor_id,
        ]);

        return redirect()->route('group.index')->with('success', 'Group added successfully ✅');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $group = Group::findOrFail($id);
        $projects = Project::all();
        $supervisors = User::where('role', 'supervisor')->get();
        return view('backend.admin.group.edit', compact('group', 'projects', 'supervisors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        $group = Group::findOrFail($id);

        $group->update([
            'project_id' => $request->project_id,
            'supervisor_id' => $request->supervisor_id,
        ]);

        return redirect()->route('group.index')->with('success', 'Group updated successfully ✅');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $group = Group::findOrFail($id);
        $group->delete();

        return redirect()->route('group.index')->with('success', 'Group deleted successfully 🗑️');
    }
}
