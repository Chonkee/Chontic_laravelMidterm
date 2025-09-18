<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = [
            [
                'id' => 1,
                'title' => 'Introduction to Programming',
                'description' => 'Learn the basics of programming using Python.',
                'credits' => 3,
            ],
            [
                'id' => 2,
                'title' => 'Data Structures and Algorithms',
                'description' => 'Explore fundamental data structures and algorithms.',
                'credits' => 4,
            ],
            [
                'id' => 3,
                'title' => 'Web Development',
                'description' => 'Build dynamic websites using HTML, CSS, and JavaScript.',
                'credits' => 3,
            ],
        ];

        return view('courses.index', compact('courses'));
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
