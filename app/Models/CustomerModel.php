<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'full_name',
        'email',
        'phone',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function searchForAdmin(?string $search): self
    {
        $search = trim((string) $search);
        if ($search !== '') {
            $this->groupStart()
                ->like('full_name', $search)
                ->orLike('email', $search)
                ->orLike('phone', $search)
                ->groupEnd();
        }

        return $this->orderBy('id', 'DESC');
    }

    public function getForPos(): array
    {
        return $this->orderBy('full_name', 'ASC')->findAll();
    }

    public function hasSales(int $customerId): bool
    {
        return $this->db->table('sales')
            ->where('customer_id', $customerId)
            ->limit(1)
            ->countAllResults() > 0;
    }
}
