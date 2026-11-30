@extends('layouts.app')

@section('title', $course->title)

@section('content')

    <a class="back-link" href="{{ route('courses.index') }}">&larr; Back to all courses</a>

    <article class="course-details">

        <header class="course-details__header">
            <span class="badge badge--code">{{ $course->code }}</span>
            <h1>{{ $course->title }}</h1>
            <p class="course-details__meta">
                {{ $course->credits }} credit{{ $course->credits == 1 ? '' : 's' }}
                &middot; taught by {{ $course->instructor->name }}
            </p>
        </header>

        <section class="course-details__body">
            <h2>Description</h2>

            {{-- Handle missing optional information gracefully. --}}
            @if ($course->description)
                <p>{{ $course->description }}</p>
            @else
                <p class="empty-note">No description has been provided for this course yet.</p>
            @endif
        </section>

        <section class="instructor-box">
            <h2>Course Instructor</h2>
            <dl class="instructor-list">
                <div class="instructor-list__row">
                    <dt>Name</dt>
                    {{-- The instructor is retrieved through the belongsTo relationship. --}}
                    <dd>{{ $course->instructor->name }}</dd>
                </div>
                <div class="instructor-list__row">
                    <dt>Email</dt>
                    <dd><a href="mailto:{{ $course->instructor->email }}">{{ $course->instructor->email }}</a></dd>
                </div>
                @if ($course->instructor->department)
                    <div class="instructor-list__row">
                        <dt>Department</dt>
                        <dd>{{ $course->instructor->department }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        {{-- Uses the hasMany relationship from the other side: Instructor::courses(). --}}
        @php($otherCourses = $course->instructor->courses->where('id', '!=', $course->id)->sortBy('code'))

        @if ($otherCourses->isNotEmpty())
            <section class="related-courses">
                <h2>Other courses taught by {{ $course->instructor->name }}</h2>
                <ul class="related-courses__list">
                    @foreach ($otherCourses as $other)
                        <li>
                            <a href="{{ route('courses.show', ['id' => $other->id]) }}">
                                <strong>{{ $other->code }}</strong> &mdash; {{ $other->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

    </article>

@endsection
