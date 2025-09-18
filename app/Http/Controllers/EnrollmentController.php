<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $enrollments = [
            [
                'id' => 1,
                'student_name' => 'John Doe',
                'course_title' => 'Introduction to Programming',
                'enrollment_date' => '2023-01-15',
            ],
            [
                'id' => 2,
                'student_name' => 'Jane Smith',
                'course_title' => 'Data Structures and Algorithms',
                'enrollment_date' => '2023-02-10',
            ],
            [
                'id' => 3,
                'student_name' => 'Alice Johnson',
                'course_title' => 'Web Development',
                'enrollment_date' => '2023-03-05',
            ],
        ];

        return view('enrollments.index', compact('enrollments'));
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
        //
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
