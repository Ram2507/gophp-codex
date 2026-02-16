<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseCurriculumItemModel extends Model
{
    protected $table = 'course_curriculum_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'course_id',
        'timeframe',
        'title',
        'description',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
