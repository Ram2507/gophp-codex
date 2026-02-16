<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class UserActivationModel extends Model
{
    protected $table = 'user_activations';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'user_id',
        'token_hash',
        'expires_at',
        'used_at',
        'created_at',
    ];

    public function findValidToken(string $tokenHash): ?array
    {
        return $this->where('token_hash', $tokenHash)
            ->where('used_at', null)
            ->where('expires_at >=', Time::now()->toDateTimeString())
            ->first();
    }
}
