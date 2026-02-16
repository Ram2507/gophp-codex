<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminCourseModel extends Model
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
     * @var list<string>|null
     */
    private ?array $columns = null;

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $builder = $this->builder()
            ->select('id')
            ->where('slug', $slug);

        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults() > 0;
    }

    public function sanitizePayload(array $payload): array
    {
        $validColumns = array_flip($this->getColumns());

        return array_intersect_key($payload, $validColumns);
    }

    /**
     * @return list<string>
     */
    private function getColumns(): array
    {
        if ($this->columns !== null) {
            return $this->columns;
        }

        $this->columns = $this->db->getFieldNames($this->table);

        return $this->columns;
    }
}
