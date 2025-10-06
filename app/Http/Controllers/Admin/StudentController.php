<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('backend.admin.student.inbox', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups= Group::all();
        $departments= Department::all();
        return view('backend.admin.student.create',compact('groups','departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'department_id'    => 'required',
            'group_id' => 'required',
        ]);

        Student::create([
            'name'     => $validated['name'],
            'department_id'    => $validated['department_id'],
            'group_id' => $validated['group_id']
        ]);

        return redirect()->back()->with('success', 'Student added successfully!');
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
        $student = Student::findOrFail($id);
        $groups= Group::all();
        $departments= Department::all();
        return view('backend.admin.student.edit',compact('groups','departments','student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'department_id'    => 'required',
            'group_id' => 'required',
        ]);
        $student->email = $validated['name'];
        $student->department_id = $validated['department_id'];
        $student->group_id = $validated['group_id'];

        $student->save();

        return redirect()->route('student.edit', $student->id)->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('student.index');
    }
}
