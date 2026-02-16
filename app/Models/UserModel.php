<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'username',
        'email',
        'role',
        'password_hash',
        'gender',
        'mobile',
        'avatar',
        'is_active',
        'terms_accepted_at',
        'ip_address',
        'email_verified_at',
        'last_login_at',
        'created_at',
        'updated_at',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}
