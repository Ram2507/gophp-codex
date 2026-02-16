<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseQuickInfoModel extends Model
{
    protected $table = 'course_quick_infos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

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
