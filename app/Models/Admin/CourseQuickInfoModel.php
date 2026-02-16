<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class CourseQuickInfoModel extends Model
{
    protected $table = 'course_quick_infos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'course_id',
        'icon_class',
        'label',
        'value',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
