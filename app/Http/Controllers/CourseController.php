<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Show the list of all available courses.
     *
     * Course::with('instructor') eagerly loads the related instructor
     * for every course in a single extra query (avoids the N+1 problem),
     * because the course card displays the instructor's name.
     */
    public function index(): View
    {
        $courses = Course::with('instructor')
            ->orderBy('title')
            ->get();

        return view('courses.index', ['courses' => $courses]);
    }

    /**
     * Show the details of one course, identified by the {id} route parameter.
     *
     * findOrFail() throws a ModelNotFoundException when no course has the
     * given id, and Laravel's standard error handling converts it into a
     * 404 "Not Found" response.
     */
    public function show(string $id): View
    {
        $course = Course::with('instructor')->findOrFail($id);

        return view('courses.show', ['course' => $course]);
    }
}
