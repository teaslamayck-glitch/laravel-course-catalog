<?php

namespace App\View\Components;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CourseCard extends Component
{
    /**
     * The course to display. Declaring it as a public constructor property
     * makes it automatically available inside the component's Blade view.
     */
    public function __construct(
        public Course $course,
    ) {}

    /**
     * The Blade template used to render this component.
     */
    public function render(): View
    {
        return view('components.course-card');
    }
}
