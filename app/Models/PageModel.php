<?php

namespace App\Models;

class PageModel
{
    /**
     * @var array<string, array<string, string>>
     */
    private array $pages = [
        'home' => [
            'title' => 'GoPHP Training & Development',
            'metaDescription' => 'GoPHP delivers job-ready training, job support, and web/mobile development services.',
            'active' => 'home',
            'bodyClass' => '',
        ],
        'services' => [
            'title' => 'Services | GoPHP Training & Development',
            'metaDescription' => 'Explore GoPHP training, job support, web development, and mobile app development services.',
            'active' => 'services',
            'bodyClass' => 'inner-page',
        ],
        'courses' => [
            'title' => 'Courses | GoPHP Training & Development',
            'metaDescription' => 'Explore GoPHP courses in web development, mobile apps, data science, and full-stack engineering.',
            'active' => 'courses',
            'bodyClass' => 'inner-page',
        ],
        'course_details' => [
            'title' => 'Full Stack Web Development | GoPHP',
            'metaDescription' => 'Course details for GoPHP Full Stack Web Development training program.',
            'active' => 'courses',
            'bodyClass' => 'course-page',
            'ctaLabel' => 'Enroll Now',
        ],
        'learning_paths' => [
            'title' => 'Learning Paths | GoPHP Training & Development',
            'metaDescription' => 'Role-based learning paths for frontend, backend, full-stack, data, and mobile development.',
            'active' => 'learning-paths',
            'bodyClass' => 'inner-page',
        ],
        'projects' => [
            'title' => 'Projects | GoPHP Training & Development',
            'metaDescription' => 'Explore GoPHP training projects, capstones, and real-world builds across web, mobile, and data.',
            'active' => 'projects',
            'bodyClass' => 'inner-page',
        ],
        'contact' => [
            'title' => 'Contact | GoPHP Training & Development',
            'metaDescription' => 'Contact GoPHP for training programs, job support, and web/mobile development services.',
            'active' => 'contact',
            'bodyClass' => 'inner-page',
        ],
    ];

    /**
     * @return array<string, string>|null
     */
    public function get(string $page): ?array
    {
        return $this->pages[$page] ?? null;
    }
}
