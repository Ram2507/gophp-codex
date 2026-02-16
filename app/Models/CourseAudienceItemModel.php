<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseAudienceItemModel extends Model
{
    protected $table = 'course_audience_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
