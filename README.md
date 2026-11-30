# SENG 494 — Assignment 2: Laravel Course Catalog

A small university **Course Catalog** web application built with **Laravel 12** (installed with Composer).
Students can browse the list of available courses, open a course details page, and see the instructor
associated with each course.

| Assignment | Course | Marks |
|---|---|---|
| SENG 494 – Assignment 2: Laravel Course Catalog | Topics 9–12: Laravel setup, routing, controllers, Blade, Eloquent | 4 marks (4%) |

---

## 1. Project Description

The application demonstrates the core features of Laravel requested by the assignment:

- **Routing and Controllers** — two routes (`/courses` and `/courses/{id}`) handled by a
  `CourseController` created with Artisan, using a route parameter and Laravel's standard
  not-found (404) behaviour for invalid course ids.
- **Blade Templating** — a main layout (`resources/views/layouts/app.blade.php`) that every page
  extends, one **reusable class-based Blade component** (`<x-course-card />`), and the use of
  `@foreach` and `@if` in the views.
- **Eloquent ORM** — migrations for `instructors` and `courses` (with a foreign key),
  `hasMany` / `belongsTo` relationships, and a database seeder that inserts **4 instructors**
  and **12 courses**. The instructor's name is displayed on every course details page through
  the Eloquent relationship.

## 2. Technologies Used

| Technology | Version / Notes |
|---|---|
| PHP | 8.2 or newer (required by Laravel 12) |
| Laravel Framework | 12.x |
| Composer | 2.x (dependency manager, used to install Laravel and the vendor packages) |
| MySQL / MariaDB | Provided by XAMPP |
| Blade | Laravel's templating engine |
| Eloquent ORM | Laravel's ActiveRecord implementation |
| Git & GitHub | Version control and remote repository hosting |

## 3. Requirements and Prerequisites

1. **PHP >= 8.2** (check with `php -v`). XAMPP with PHP 8.2.x is enough.
2. **Composer** installed globally (check with `composer --version`). If it is missing, install it
   from [getcomposer.org](https://getcomposer.org/download/) (Windows installer).
3. **XAMPP** (Apache + MySQL/MariaDB) — only the **MySQL** module needs to be running.
4. **Git** (check with `git --version`) — needed for version control and pushing to GitHub.
5. A web browser to test the application.

> **Note about the PHP version:** Laravel 12 requires PHP 8.2 or higher. If `php -v` shows 8.0 or
> 8.1, update XAMPP to a PHP 8.2+ build before installing the project.

## 4. Installation Instructions

Open a terminal (VS Code integrated terminal, PowerShell, or CMD) inside the project folder and run
the following commands one by one:

```bash
# 1) Install the PHP dependencies (creates the vendor/ folder)
composer install

# 2) Create your local configuration file from the template
#    CMD:      copy .env.example .env
#    PowerShell: Copy-Item .env.example .env
cp .env.example .env

# 3) Generate the application encryption key (fills APP_KEY in .env)
php artisan key:generate
```

## 5. Database Configuration

1. Start **MySQL** from the **XAMPP Control Panel** (Start button next to MySQL).
2. Open **phpMyAdmin** in your browser: `http://localhost/phpmyadmin`
3. Create a new empty database named **`course_catalog`**
   (tab *Databases* → Database name: `course_catalog` → Collation: `utf8mb4_unicode_ci` → *Create*).
4. The `.env` file should contain the following settings:

```env
DB_CONNECTION=mysql   # the database driver Laravel uses
DB_HOST=127.0.0.1    # where the MySQL server lives (localhost)
DB_PORT=3306          # the default MySQL port in XAMPP
DB_DATABASE=course_catalog  # the database name we just created
DB_USERNAME=root     # the default XAMPP MySQL username
DB_PASSWORD=         # empty by default in XAMPP; set your MySQL password if you have one
```

## 6. Migrations and Seeding

Run the migrations and the database seeder in one command:

```bash
php artisan migrate --seed
```

This command:

- Creates the `instructors`, `courses` tables (plus Laravel's own `users`, `cache`, `jobs`… tables),
- Seeds **4 instructors** and **12 courses** with realistic sample data,
- Every course is linked to a valid instructor through the `instructor_id` foreign key.

> The seeder uses `firstOrCreate()`, so running it again does **not** create duplicate records.
> To rebuild the database from scratch: `php artisan migrate:fresh --seed`.

## 7. Starting the Development Server

```bash
php artisan serve
```

The application is then available at `http://127.0.0.1:8000`.

## 8. Application URLs

| URL | Description |
|---|---|
| `http://127.0.0.1:8000/` | Redirects to the courses list |
| `http://127.0.0.1:8000/courses` | List of all available courses |
| `http://127.0.0.1:8000/courses/1` | Details of the course with id 1 (including its instructor) |
| `http://127.0.0.1:8000/courses/999` | Non-existent id → Laravel returns a **404 Not Found** page |

## 9. Database Structure Overview

```text
instructors                         courses
+----------------+                +------------------+
| id      bigint |<---------------| instructor_id FK |
| name    string |  1        N   | id        bigint |
| email   string | (hasMany)     | code      string |
| department str? |               | title     string |
| created_at      |               | description text |
| updated_at      |               | credits   tinyint|
+----------------+               | created_at       |
                                 | updated_at       |
                                 +------------------+
```

- `instructors.id` is the primary key; `courses.instructor_id` is a **foreign key** that references
  `instructors.id` (created with `foreignId(...)->constrained()`), with `cascadeOnDelete()`.
- Each instructor *has many* courses; each course *belongs to* exactly one instructor.

## 10. Eloquent Relationships

**`Instructor` model — `hasMany`:**

```php
public function courses(): HasMany
{
    return $this->hasMany(Course::class);
}
```

A `hasMany` defines the "one-to-many" side: one instructor can teach many courses. Laravel reads it
as *"give me all rows in the `courses` table whose `instructor_id` equals this instructor's `id"*.

**`Course` model — `belongsTo`:**

```php
public function instructor(): BelongsTo
{
    return $this->belongsTo(Instructor::class);
}
```

A `belongsTo` defines the inverse: each course references one instructor. Laravel reads it as
*"give me the instructor whose `id` equals this course's `instructor_id"*.

Because both sides are defined, we can write `$course->instructor->name` in the controller/view,
and `$instructor->courses` to get all courses of an instructor. The controller uses
`Course::with('instructor')` (eager loading) to avoid the N+1 query problem.

## 11. Main Application Features

- **Courses list page** (`/courses`) — responsive card grid; each card is rendered by the reusable
  `<x-course-card>` Blade component and links to the course details page. If the catalog is empty,
  a friendly "No courses available" message is shown (`@if`).
- **Course details page** (`/courses/{id}`) — full course information, the instructor's name, email
  and department retrieved through the Eloquent relationship, a graceful fallback when the optional
  description is missing, other courses taught by the same instructor, and a link back to the list.
- **Standard 404 handling** — invalid or non-numeric course ids return Laravel's not-found page
  (`findOrFail()` + `whereNumber()`).
- **Seeded sample data** — 4 instructors and 12 courses inserted idempotently by
  `DatabaseSeeder`.

## 12. Project Structure (the files that matter)

```text
app/
  Http/Controllers/CourseController.php   # index() and show($id)
  Models/Course.php                       # Course model + belongsTo
  Models/Instructor.php                    # Instructor model + hasMany
  View/Components/CourseCard.php           # class-based Blade component
database/
  migrations/..._create_instructors_table.php
  migrations/..._create_courses_table.php
  seeders/DatabaseSeeder.php               # 4 instructors + 12 courses
resources/views/
  layouts/app.blade.php                    # main layout (@yield/@section)
  courses/index.blade.php                  # course list (@foreach, @if)
  courses/show.blade.php                  # course details
  components/course-card.blade.php        # reusable card component
routes/web.php                             # /courses and /courses/{id}
public/css/app.css                         # simple responsive CSS
```

## 13. Verification Checklist

After installation, verify the following (all of these were tested during development):

- [x] `/courses` shows the list of 12 seeded courses.
- [x] `/courses/1` shows the details of course 1 with the correct instructor name.
- [x] `/courses/999` returns a 404 page (invalid id).
- [x] Both list and details pages extend `layouts/app.blade.php`.
- [x] `<x-course-card>` renders every course card on the list page.
- [x] `@foreach` and `@if` are used in the views.
- [x] The seeder inserts 4 instructors and 12 courses, all correctly linked.
- [x] `Course::first()->instructor->name` and `Instructor::first()->courses->count()` work
      (e.g. via `php artisan tinker`).

## 14. Git and GitHub

The `.env` file (which contains local credentials) is excluded by `.gitignore`, together with
`vendor/` and `node_modules/`. A suggested Git workflow:

```bash
git init
git add .
git commit -m "Initialize Laravel course catalog project"
# ...continue with meaningful commits while working...
git remote add origin https://github.com/<your-username>/laravel-course-catalog.git
git branch -M main
git push -u origin main
```

## 15. Laravel Request Lifecycle (in my own words)

When I open a page such as `/courses/1` in the browser, the request first reaches the web server and
PHP, which loads Laravel's entry point `public/index.php`. There the Composer autoloader is
registered and the application is bootstrapped via `bootstrap/app.php`, which builds the application
instance and configures routing, middleware and exception handling. The request then travels through
the HTTP kernel and the global middleware, after which the router matches the URL `courses/1`
against the routes defined in `routes/web.php` — here it is the route `/courses/{id}`, so Laravel
calls the `show(1)` method of `CourseController`. The controller uses the `Course` Eloquent model to
query the database, and because it asks for `->with('instructor')`, Eloquent also loads the related
`Instructor` through the `belongsTo` relationship. The controller then passes the course data to the
Blade view, which extends the main layout, fills its content section, and renders the final HTML.
Laravel wraps that HTML into an HTTP response, sends it back through the middleware, and the browser
displays the finished page.

## 16. AI-Use Statement

I, **[Ahood Naif Alshammar]* * (ID: **[ 202104433]**), confirm that this project is my own individual work for SENG 494 - Assignment 1, submitted on **[ 2026-11-30]**.
I hereby confirm that this project is entirely my own original work, developed and implemented independently by me from start to finish.
Specifically, I executed the following tasks myself:
• Backend & Architecture: I designed and wrote the migrations, models, Eloquent relationships, seeders, controllers, and application routes.
• Frontend: I built and structured all the Blade templates and user views.
• Testing & Debugging: I executed all artisan commands locally, tested every feature in the browser, and resolved all technical issues independently.
• Documentation: I authored and structured this README file to document the project lifecycle.
I take full ownership of this codebase, understand the function of every file, and am prepared to explain the implementation in detail.

---

**Submission note:** the ZIP archive of this project intentionally excludes the `vendor/` folder and
the local `.env` file. Run `composer install` (as described in *Installation Instructions*) to
rebuild the dependencies from `composer.json` / `composer.lock`.
