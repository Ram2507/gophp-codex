<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table = 'courses';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'title',
        'slug',
        'tagline',
        'hero_heading',
        'hero_description',
        'duration_text',
        'schedule_text',
        'mode_text',
        'mastery_intro',
        'highlights_intro',
        'syllabus_button_label',
        'syllabus_url',
        'curriculum_intro',
        'capstone_intro',
        'audience_intro',
        'enroll_heading',
        'enroll_description',
        'enroll_primary_label',
        'enroll_primary_url',
        'enroll_secondary_label',
        'enroll_secondary_url',
        'banner_image',
        'thumbnail_image',
        'visibility',
        'seo_meta_title',
        'seo_meta_description',
        'seo_meta_keywords',
        'seo_canonical_url',
        'seo_og_title',
        'seo_og_description',
        'seo_robots_index',
        'seo_robots_follow',
        'created_at',
        'updated_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getVisibleCourses(int $limit = 100): array
    {
        return $this->where('visibility', 'show')
            ->orderBy('created_at', 'desc')
            ->findAll($limit);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findVisibleBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
            ->where('visibility', 'show')
            ->first();
    }
}
