<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class CourseCapstoneProjectModel extends Model
{
    protected $table = 'course_capstone_projects';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
