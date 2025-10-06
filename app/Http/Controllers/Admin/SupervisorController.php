<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Supervisor;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supervisors = Supervisor::all();
        $departments = Department::all();
        return view('backend.admin.supervisor.inbox', compact('supervisors', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('backend.admin.supervisor.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'department_id'    => 'required',
        ]);

        Supervisor::create([
            'name'     => $validated['name'],
            'department_id'    => $validated['department_id'],
        ]);

        return redirect()->back()->with('success', 'User added successfully!');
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
    public function edit(string $id, Request $request)
    {
        $supervisor = Supervisor::findOrFail($id);
        $departments = Department::all();
        return view('backend.admin.supervisor.edit', compact('supervisor','departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $supervisor = Supervisor::findOrFail($id);
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'department_id'    => 'required',
        ]);
        $supervisor->name  = $validated['name'];
        $supervisor->email = $validated['department_id'];
        $supervisor->save();
        return redirect()->route('supervisor.edit', $supervisor->id)->with('success', 'Supervisor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $supervisor = Supervisor::findOrFail($id);

        $supervisor->delete();

        return redirect()->back()->with('success', 'Supervisor deleted successfully!');
    }
}
