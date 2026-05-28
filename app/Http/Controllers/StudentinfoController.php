<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student_info;

class StudentinfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $student_info = Student_info::all();
        return view('index', compact('student_info'));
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
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'birthday' => 'required|date',
            'email' => 'required|email|max:255',
        ]);

        if ($file = $request->file('image')) {
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image'), $name);
            $validate['student_id'] = $name;
        }

        Student_info::create($validate);
        return redirect()->back()->with('message', 'Student information added successfully!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
