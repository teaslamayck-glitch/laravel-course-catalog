<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| The course catalog needs exactly two routes (Task 1 of the assignment):
| a courses list and a course details page that uses a route parameter.
|
*/

// The site root simply redirects to the courses list.
Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Course list: handled by CourseController::index().
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

// Course details: the {id} route parameter identifies the requested course.
// whereNumber() makes Laravel return a 404 for non-numeric ids such as /courses/abc.
Route::get('/courses/{id}', [CourseController::class, 'show'])
    ->whereNumber('id')
    ->name('courses.show');
