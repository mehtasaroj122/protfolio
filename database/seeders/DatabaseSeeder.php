<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Service;
use App\Models\Experience;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::where('email', 'admin@portfolio.com')->delete();

        Profile::where('email', 'sitalmahato077@gmail.com')
            ->orWhere('name', 'Sital Mahato')
            ->delete();

        Project::whereIn('title', [
            'MMP Management Platform',
            'E-Commerce Solution',
            'IT-DMS: Enterprise Suite',
            'Smart Task Analytics',
            'Dynamic Weather Hub',
            'Academic Result Portal',
        ])->delete();

        Service::whereIn('title', [
            'Full Stack Development',
            'UI/UX Design',
            'Laravel & PHP Systems',
            'Mobile-First Web Design',
            'Deployment & DevOps',
        ])->delete();

        Experience::whereIn('title', [
            'Web Developer',
            'Web Designer',
            'Production Projects',
            'Full Stack Mastery',
        ])->delete();

        Skill::whereIn('name', [
            'UI/UX',
            'Responsive',
        ])->delete();

        User::updateOrCreate(
            ['email' => 'mehtasaroj122@gmail.com'],
            [
                'name' => 'Saroj Kumar Mehta',
                'password' => Hash::make('mehtasaroj122'),
            ]
        );

        Profile::updateOrCreate(
            ['email' => 'mehtasaroj122@gmail.com'],
            [
                'name' => 'Saroj Kumar Mehta',
                'title' => 'Android & Web Developer',
                'bio' => "I'm Saroj Kumar Mehta, a passionate IT student and Android & Web Developer from Inaruwa, Sunsari, Nepal. Currently pursuing a Diploma in Information Technology at Manmohan Memorial Polytechnic, I enjoy building secure, responsive, and user-friendly web and mobile applications. I have hands-on experience with Laravel, PHP, MySQL, Kotlin, REST APIs, HTML, CSS, JavaScript, Tailwind CSS, Git, and GitHub. I focus on creating practical software solutions with clean code, modern UI, and real-world usability.",
                'email' => 'mehtasaroj122@gmail.com',
                'phone' => '+977 9807044875',
                'location' => 'Inaruwa, Sunsari, Nepal',
                'avatar' => 'images/image.png',
                'resume' => 'images/saroj_cv.pdf',
                'github' => 'https://github.com/mehtasaroj122',
                'linkedin' => 'https://www.linkedin.com/in/saroj-mehta-585583376/',
                'availability' => 'Available for Work / Freelance / Internship',
                'typewriter_words' => [
                    'Android & Web Developer',
                    'Laravel Developer',
                    'Kotlin Android Developer',
                    'Full Stack Developer',
                    'REST API Developer',
                    'IT Student · Nepal 🇳🇵'
                ],
            ]
        );

        $skills = [
            // Frontend
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'HTML5', 'order' => 1],
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'CSS3', 'order' => 2],
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'JavaScript', 'order' => 3],
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'Tailwind CSS', 'order' => 4],
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'React', 'order' => 5],
            ['category' => 'Frontend', 'icon' => '🎨', 'name' => 'Responsive Design', 'order' => 6],

            // Backend
            ['category' => 'Backend', 'icon' => '⚙️', 'name' => 'PHP', 'order' => 7],
            ['category' => 'Backend', 'icon' => '⚙️', 'name' => 'Laravel', 'order' => 8],
            ['category' => 'Backend', 'icon' => '⚙️', 'name' => 'REST API', 'order' => 9],
            ['category' => 'Backend', 'icon' => '⚙️', 'name' => 'Node.js', 'order' => 10],
            ['category' => 'Backend', 'icon' => '⚙️', 'name' => 'Java', 'order' => 11],

            // Mobile
            ['category' => 'Mobile', 'icon' => '📱', 'name' => 'Kotlin', 'order' => 12],
            ['category' => 'Mobile', 'icon' => '📱', 'name' => 'Android Development', 'order' => 13],
            ['category' => 'Mobile', 'icon' => '📱', 'name' => 'Retrofit', 'order' => 14],
            ['category' => 'Mobile', 'icon' => '📱', 'name' => 'MVVM Architecture', 'order' => 15],

            // Database
            ['category' => 'Database', 'icon' => '🗃️', 'name' => 'MySQL', 'order' => 16],
            ['category' => 'Database', 'icon' => '🗃️', 'name' => 'MongoDB', 'order' => 17],
            ['category' => 'Database', 'icon' => '🗃️', 'name' => 'Redis', 'order' => 18],

            // Design
            ['category' => 'Design', 'icon' => '🎭', 'name' => 'Figma', 'order' => 19],
            ['category' => 'Design', 'icon' => '🎭', 'name' => 'UI/UX Design', 'order' => 20],

            // Tools
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'Git', 'order' => 21],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'GitHub', 'order' => 22],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'Postman', 'order' => 23],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'VS Code', 'order' => 24],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'cPanel', 'order' => 25],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'Vercel', 'order' => 26],
            ['category' => 'Tools', 'icon' => '🛠️', 'name' => 'Netlify', 'order' => 27],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }

        $projects = [
            [
                'title' => 'Library Management System',
                'description' => 'A complete role-based Library Management System built with Laravel, MySQL, and Kotlin Android. The system includes Admin, Staff, and Student portals, book management, issue and return tracking, fines, book requests, notifications, profile management, authentication, REST API integration, and mobile app support.',
                'image' => 'images/lms.png',
                'images' => null,
                'tags' => [
                    'Laravel',
                    'PHP',
                    'MySQL',
                    'Kotlin',
                    'Android',
                    'REST API',
                    'Tailwind CSS',
                    'GitHub'
                ],
                'live_url' => 'https://lms.saroj00.com.np/',
                'github_url' => '#',
                'order' => 1,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title' => $project['title']],
                $project
            );
        }

        $services = [
            [
                'title' => 'Web Development',
                'description' => 'Responsive and user-friendly websites using HTML, CSS, JavaScript, Tailwind CSS, PHP, Laravel, and MySQL.',
                'icon' => '🖥️',
                'features' => [
                    'Responsive Website Design',
                    'Laravel Web Applications',
                    'Dynamic Pages & Dashboards',
                    'Clean and Maintainable Code'
                ],
                'is_popular' => true,
                'order' => 1,
            ],
            [
                'title' => 'Android App Development',
                'description' => 'Modern Android applications using Kotlin, Retrofit, REST API integration, and local data handling.',
                'icon' => '📱',
                'features' => [
                    'Kotlin Android Apps',
                    'REST API Integration',
                    'Login & Session Handling',
                    'Offline-friendly App Features'
                ],
                'is_popular' => true,
                'order' => 2,
            ],
            [
                'title' => 'Laravel & PHP Backend',
                'description' => 'Secure backend systems with authentication, role-based access, database management, and API development.',
                'icon' => '⚙️',
                'features' => [
                    'Laravel Backend Development',
                    'Role-based Access Control',
                    'Authentication Systems',
                    'Admin, Staff, and Student Modules'
                ],
                'is_popular' => false,
                'order' => 3,
            ],
            [
                'title' => 'Database & API Integration',
                'description' => 'Database design and API integration for web and mobile applications using MySQL and REST APIs.',
                'icon' => '🗄️',
                'features' => [
                    'MySQL Database Design',
                    'REST API Development',
                    'API Testing with Postman',
                    'Mobile App Backend Connection'
                ],
                'is_popular' => false,
                'order' => 4,
            ],
            [
                'title' => 'UI/UX & Responsive Design',
                'description' => 'Clean, simple, and mobile-friendly interfaces with modern layouts and better user experience.',
                'icon' => '🎨',
                'features' => [
                    'Figma UI Planning',
                    'Mobile-first Layouts',
                    'Dashboard UI Design',
                    'Dark Mode Friendly Design'
                ],
                'is_popular' => false,
                'order' => 5,
            ],
            [
                'title' => 'Deployment & Maintenance',
                'description' => 'Project setup, GitHub management, hosting configuration, and basic maintenance support.',
                'icon' => '🚀',
                'features' => [
                    'Git & GitHub Workflow',
                    'cPanel Hosting Setup',
                    'Environment Configuration',
                    'Project Debugging & Updates'
                ],
                'is_popular' => false,
                'order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }

        $experiences = [
            [
                'type' => 'work',
                'title' => 'Android & Web Developer',
                'subtitle' => 'Personal Projects',
                'date_range' => '2024 — Present',
                'description' => 'Building practical web and Android applications with focus on clean UI, backend integration, database design, authentication, and real-world usability.',
                'tags' => ['Laravel', 'Kotlin', 'MySQL', 'REST API'],
                'order' => 1,
            ],
            [
                'type' => 'work',
                'title' => 'Library Management System Developer',
                'subtitle' => 'Final Year Project',
                'date_range' => '2026',
                'description' => 'Developed a complete Library Management System with Admin, Staff, and Student portals, Laravel backend, MySQL database, REST APIs, and Kotlin Android mobile application.',
                'tags' => ['Laravel', 'PHP', 'MySQL', 'Kotlin', 'Android'],
                'order' => 2,
            ],
            [
                'type' => 'work',
                'title' => 'Frontend & UI Developer',
                'subtitle' => 'Portfolio and Academic Projects',
                'date_range' => '2024 — Present',
                'description' => 'Designed responsive pages, dashboards, forms, and user interfaces using HTML, CSS, JavaScript, Tailwind CSS, and Figma.',
                'tags' => ['HTML', 'CSS', 'JavaScript', 'Tailwind CSS', 'Figma'],
                'order' => 3,
            ],
            [
                'type' => 'education',
                'title' => 'Diploma in Information Technology',
                'subtitle' => 'Manmohan Memorial Polytechnic',
                'date_range' => '2023 — 2026',
                'description' => 'Pursuing Diploma in Information Technology with focus on programming, database management, web development, mobile application development, networking, and software engineering concepts.',
                'tags' => ['IT Diploma', 'Software Development', 'Database', 'Networking'],
                'order' => 4,
            ],
            [
                'type' => 'education',
                'title' => 'Self-directed Learning',
                'subtitle' => 'Web, Laravel, Android & Full Stack Development',
                'date_range' => '2024 — Present',
                'description' => 'Continuously learning and practicing Laravel, Android development, REST API integration, Git, GitHub, deployment, and modern full-stack development tools.',
                'tags' => ['Laravel', 'Android', 'APIs', 'GitHub'],
                'order' => 5,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::updateOrCreate(
                ['title' => $experience['title']],
                $experience
            );
        }
    }
}
