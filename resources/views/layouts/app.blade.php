<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="University course catalog built with Laravel for SENG 494 Assignment 2.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Course Catalog') | SENG 494 Course Catalog</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="site">

    <header class="site-header">
        <div class="wrap nav">
            <a class="brand" href="{{ route('courses.index') }}">
                <span class="brand__mark" aria-hidden="true">CC</span>
                <span class="brand__text">Course Catalog</span>
            </a>
            <nav class="nav__links" aria-label="Main navigation">
                <a href="{{ route('courses.index') }}">Courses</a>
            </nav>
        </div>
    </header>

    <main class="site-main wrap">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <p>SENG 494 &mdash; Assignment 2 &mdash; Laravel Course Catalog</p>
        </div>
    </footer>

</body>
</html>
