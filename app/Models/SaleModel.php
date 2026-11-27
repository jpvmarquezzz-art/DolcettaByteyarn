<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table            = 'sales';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'customer_id',
        'sold_by',
        'quantity',
        'total_price',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function getMetricsForRange(string $startDatetime, string $endDatetime): array
    {
        $row = $this->db->table('sales')
            ->select('COALESCE(SUM(total_price), 0.00) AS revenue, COUNT(*) AS transaction_count, COALESCE(SUM(quantity), 0) AS units_sold', false)
            ->where('created_at >=', $startDatetime)
            ->where('created_at <=', $endDatetime)
            ->get()
            ->getRowArray();

        return [
            'revenue'           => number_format((float) ($row['revenue'] ?? 0), 2, '.', ''),
            'transaction_count' => (int) ($row['transaction_count'] ?? 0),
            'units_sold'        => (int) ($row['units_sold'] ?? 0),
        ];
    }

    public function getRecentSales(int $limit = 6): array
    {
        return $this->db->table('sales s')
            ->select('s.id, s.quantity, s.total_price, s.created_at, p.name AS product_name, c.full_name AS customer_name, u.full_name AS staff_name')
            ->join('products p', 'p.id = s.product_id', 'inner')
            ->join('customers c', 'c.id = s.customer_id', 'left')
            ->join('users u', 'u.id = s.sold_by', 'inner')
            ->orderBy('s.created_at', 'DESC')
            ->orderBy('s.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function buildHistoryQuery(?string $search = null, ?string $dateFrom = null, ?string $dateTo = null): self
    {
        $this->select('sales.id, sales.quantity, sales.total_price, sales.created_at, products.name AS product_name, customers.full_name AS customer_name, users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id', 'inner')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by', 'inner');

        $search = trim((string) $search);
        if ($search !== '') {
            $this->groupStart()
                ->like('products.name', $search)
                ->orLike('customers.full_name', $search)
                ->orLike('users.full_name', $search)
                ->groupEnd();
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $this->where('sales.created_at >=', $dateFrom . ' 00:00:00');
        }

        if ($dateTo !== null && $dateTo !== '') {
            $this->where('sales.created_at <=', $dateTo . ' 23:59:59');
        }

        return $this->orderBy('sales.created_at', 'DESC')
            ->orderBy('sales.id', 'DESC');
    }
}
