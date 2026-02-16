<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminUserCrudModel extends Model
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

    /**
     * @var list<string>|null
     */
    private ?array $columns = null;

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $builder = $this->builder()
            ->select('id')
            ->where('email', $email);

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

    private function getColumns(): array
    {
        if ($this->columns !== null) {
            return $this->columns;
        }

        $this->columns = $this->db->getFieldNames($this->table);

        return $this->columns;
    }
}
