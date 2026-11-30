<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the database with sample instructors and courses.
     *
     * firstOrCreate() is used so the seeder is idempotent:
     * running it more than once does NOT create duplicate records.
     */
    public function run(): void
    {
        // The assignment requires at least 3 instructors. We seed 4.
        $instructors = [
            [
                'name' => 'Dr. Ahmed Al-Rashed',
                'email' => 'ahmed.rashed@university.edu',
                'department' => 'Computer Science',
            ],
            [
                'name' => 'Dr. Mona Al-Otaibi',
                'email' => 'mona.alotaibi@university.edu',
                'department' => 'Software Engineering',
            ],
            [
                'name' => 'Prof. Khalid Al-Harbi',
                'email' => 'khalid.harbi@university.edu',
                'department' => 'Information Systems',
            ],
            [
                'name' => 'Dr. Sara Al-Qahtani',
                'email' => 'sara.alqahtani@university.edu',
                'department' => 'Data Science',
            ],
        ];

        foreach ($instructors as $data) {
            Instructor::firstOrCreate(
                ['email' => $data['email']], // search condition
                $data                        // values to insert when not found
            );
        }

        // The assignment requires at least 10 courses. We seed 12.
        // Each course references its instructor by email; the seeder then
        // stores the real instructor_id, so the foreign key is always valid.
        $courses = [
            [
                'code' => 'CS101',
                'title' => 'Introduction to Computer Science',
                'credits' => 3,
                'instructor' => 'ahmed.rashed@university.edu',
                'description' => 'A foundational course covering problem-solving techniques, basic programming constructs, data representation, and an overview of the main areas of computing.',
            ],
            [
                'code' => 'CS201',
                'title' => 'Data Structures and Algorithms',
                'credits' => 4,
                'instructor' => 'ahmed.rashed@university.edu',
                'description' => 'Study of fundamental data structures such as lists, stacks, queues, trees, and graphs, along with sorting and searching algorithms and their complexity analysis.',
            ],
            [
                'code' => 'CS340',
                'title' => 'Operating Systems',
                'credits' => 3,
                'instructor' => 'ahmed.rashed@university.edu',
                'description' => 'Principles of operating system design, including processes and threads, scheduling, memory management, file systems, and concurrency control.',
            ],
            [
                'code' => 'CS230',
                'title' => 'Object-Oriented Programming',
                'credits' => 3,
                'instructor' => 'mona.alotaibi@university.edu',
                'description' => 'Object-oriented design and programming using a modern language: classes, inheritance, polymorphism, interfaces, exception handling, and design patterns.',
            ],
            [
                'code' => 'SE214',
                'title' => 'Software Engineering Fundamentals',
                'credits' => 3,
                'instructor' => 'mona.alotaibi@university.edu',
                'description' => 'Introduction to the software development life cycle, requirements engineering, UML modelling, project planning, and software quality assurance.',
            ],
            [
                'code' => 'SE317',
                'title' => 'Web Application Development',
                'credits' => 3,
                'instructor' => 'mona.alotaibi@university.edu',
                'description' => 'Building dynamic data-driven web applications with PHP and the Laravel framework: routing, controllers, Blade templating, Eloquent ORM, and database migrations.',
            ],
            [
                'code' => 'SE494',
                'title' => 'Senior Design Project',
                'credits' => 4,
                'instructor' => 'mona.alotaibi@university.edu',
                'description' => 'A capstone project in which student teams plan, design, implement, test, and present a complete software solution for a real-world problem.',
            ],
            [
                'code' => 'IS250',
                'title' => 'Introduction to Information Systems',
                'credits' => 3,
                'instructor' => 'khalid.harbi@university.edu',
                'description' => 'Overview of information systems in organisations: hardware, software, data, networks, and the role of IS in supporting business decisions and processes.',
            ],
            [
                'code' => 'IS340',
                'title' => 'Enterprise Systems and ERP',
                'credits' => 3,
                'instructor' => 'khalid.harbi@university.edu',
                'description' => 'Study of enterprise resource planning systems, business process integration, module selection, implementation strategies, and change management.',
            ],
            [
                'code' => 'DS210',
                'title' => 'Statistics for Data Science',
                'credits' => 3,
                'instructor' => 'sara.alqahtani@university.edu',
                'description' => 'Descriptive statistics, probability distributions, hypothesis testing, and correlation and regression analysis with practical data science applications.',
            ],
            [
                'code' => 'DS370',
                'title' => 'Machine Learning Fundamentals',
                'credits' => 3,
                'instructor' => 'sara.alqahtani@university.edu',
                'description' => 'Introduction to supervised and unsupervised learning: regression, classification, clustering, model evaluation, and practical use of ML libraries.',
            ],
            [
                'code' => 'DS455',
                'title' => 'Data Visualization',
                'credits' => 3,
                'instructor' => 'sara.alqahtani@university.edu',
                'description' => 'Principles and practice of effective data visualisation: chart selection, perception, dashboards, and building interactive visual analytics with modern tools.',
            ],
        ];

        foreach ($courses as $course) {
            // Look up the instructor this course belongs to.
            $instructor = Instructor::where('email', $course['instructor'])->first();

            Course::firstOrCreate(
                ['code' => $course['code']],               // search condition (unique course code)
                [
                    'title' => $course['title'],
                    'description' => $course['description'],
                    'credits' => $course['credits'],
                    'instructor_id' => $instructor->id,    // valid foreign key
                ]
            );
        }
    }
}
