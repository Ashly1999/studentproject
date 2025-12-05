<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'year' => 'required',
            'fees' => 'required|numeric',
        ]);

        Course::create([
            'name' => $request->name,
            'year' => $request->year,
            'fees' => $request->fees,
        ]);

        $courses = Course::all();
        return view('course.view', compact('courses'));
    }
    

   
}
