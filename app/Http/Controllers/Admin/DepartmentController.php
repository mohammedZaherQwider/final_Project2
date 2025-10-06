<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::all();
        return view('backend.admin.department.inbox', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.admin.department.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numOfStudents' => 'required|integer|min:0',
            'numOfSupervisors' => 'required|integer|min:0',
        ]);

        Department::create([
            'name' => $request->name,
            'numOfStudents' => $request->numOfStudents,
            'numOfSupervisors' => $request->numOfSupervisors,
        ]);

        return redirect()->back()->with('success', 'Department added successfully ✅');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $department = Department::findOrFail($id);
        return view('backend.admin.department.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numOfStudents' => 'required|integer|min:0',
            'numOfSupervisors' => 'required|integer|min:0',
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'name' => $request->name,
            'numOfStudents' => $request->numOfStudents,
            'numOfSupervisors' => $request->numOfSupervisors,
        ]);

        return redirect()->back()->with('success', 'Department updated successfully ✅');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $department = Department::findOrFail($id);
       $department->delete();

       return redirect()->back()->with('success', 'Department deleted successfully 🗑️');
    }
}
