<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class CourseHighlightModel extends Model
{
    protected $table = 'course_highlights';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'course_id',
        'highlight_text',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
