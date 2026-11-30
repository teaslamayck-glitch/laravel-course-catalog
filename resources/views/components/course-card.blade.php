{{--
    Reusable "Course Card" Blade component (class-based).
    Usage: <x-course-card :course="$course" />
    The $course variable is passed in by the component class
    App\View\Components\CourseCard and is always available here.
--}}

<article class="course-card">
    <div class="course-card__top">
        <span class="badge badge--code">{{ $course->code }}</span>
        <span class="badge badge--credits">{{ $course->credits }} credits</span>
    </div>

    <h2 class="course-card__title">
        <a href="{{ route('courses.show', ['id' => $course->id]) }}">{{ $course->title }}</a>
    </h2>

    <p class="course-card__instructor">
        Instructor: {{ $course->instructor->name }}
    </p>

    <p class="course-card__description">
        {{ $course->description ? Str::limit($course->description, 130) : 'No description available yet.' }}
    </p>

    <a class="btn btn--outline" href="{{ route('courses.show', ['id' => $course->id]) }}">
        View details &rarr;
    </a>
</article>
