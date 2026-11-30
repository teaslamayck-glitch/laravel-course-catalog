@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <section class="page-head">
        <h1>Available Courses</h1>
        <p class="page-head__subtitle">
            Currently {{ $courses->count() }} courses in the catalog.
        </p>
    </section>

    {{-- If there are no courses, show a friendly message instead of an empty grid. --}}
    @if ($courses->isEmpty())

        <div class="empty-state">
            <h2>No courses available</h2>
            <p>No courses have been added to the catalog yet. Please check back later.</p>
        </div>

    @else

        <div class="course-grid">
            @foreach ($courses as $course)
                {{-- Reusable Blade component used to render one course card. --}}
                <x-course-card :course="$course" />
            @endforeach
        </div>

    @endif

@endsection
