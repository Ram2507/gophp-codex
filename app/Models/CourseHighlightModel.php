<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseHighlightModel extends Model
{
    protected $table = 'course_highlights';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'course_id',
        'highlight_text',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
