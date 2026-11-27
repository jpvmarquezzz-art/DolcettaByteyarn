<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'full_name',
        'password',
        'avatar',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function findByUsername(string $username): ?array
    {
        $user = $this->where('username', trim($username))->first();

        return is_array($user) ? $user : null;
    }

    public function searchForAdmin(?string $search): self
    {
        $search = trim((string) $search);
        if ($search !== '') {
            $this->groupStart()
                ->like('username', $search)
                ->orLike('full_name', $search)
                ->groupEnd();
        }

        return $this->orderBy('id', 'ASC');
    }

    public function hasSales(int $userId): bool
    {
        return $this->db->table('sales')
            ->where('sold_by', $userId)
            ->limit(1)
            ->countAllResults() > 0;
    }

    public function countAllStaff(): int
    {
        return (int) $this->countAllResults();
    }
}
