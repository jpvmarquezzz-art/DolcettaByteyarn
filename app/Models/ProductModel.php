<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'price',
        'stock_quantity',
        'image',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function getPublicCatalog(): array
    {
        return $this->select('id, name, price, (stock_quantity > 0) AS in_stock, image')
            ->orderBy('(stock_quantity > 0)', 'DESC', false)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function searchForAdmin(?string $search): self
    {
        $search = trim((string) $search);
        if ($search !== '') {
            $this->like('name', $search);
        }

        return $this->orderBy('id', 'DESC');
    }

    public function getForPos(): array
    {
        return $this->orderBy('(stock_quantity > 0)', 'DESC', false)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    public function countLowStock(): int
    {
        return (int) $this->where('stock_quantity >=', 1)
            ->where('stock_quantity <=', 5)
            ->countAllResults();
    }

    public function countOutOfStock(): int
    {
        return (int) $this->where('stock_quantity', 0)
            ->countAllResults();
    }

    public function hasSales(int $productId): bool
    {
        return $this->db->table('sales')
            ->where('product_id', $productId)
            ->limit(1)
            ->countAllResults() > 0;
    }
}
