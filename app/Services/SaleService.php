<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Throwable;

class SaleService
{

    private const MAX_TOTAL_CENTAVOS = 9999999999;

    public function __construct(
        private ?BaseConnection $db = null,
    ) {
        $this->db ??= db_connect();
    }

    public function recordSale(
        int $productId,
        ?int $customerId,
        int $soldByUserId,
        int $quantity,
        ?string $createdAt = null,
        ?callable $afterStockUpdateHook = null,
    ): array {
        if ($productId <= 0) {
            return ['ok' => false, 'error' => 'Please select a valid gelato product.'];
        }

        if ($quantity <= 0) {
            return ['ok' => false, 'error' => 'Quantity must be a positive whole number.'];
        }

        if ($soldByUserId <= 0) {
            return ['ok' => false, 'error' => 'Authenticated staff member is required.'];
        }

        $saleTimestamp = $createdAt ?? manila_now();

        $this->db->transException(false);
        $this->db->transBegin();

        try {

            $staff = $this->db->table('users')
                ->select('id')
                ->where('id', $soldByUserId)
                ->get()
                ->getRowArray();

            if ($staff === null) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Your staff account could not be verified. Please sign in again.'];
            }

            if ($customerId !== null) {
                $customer = $this->db->table('customers')
                    ->select('id')
                    ->where('id', $customerId)
                    ->get()
                    ->getRowArray();

                if ($customer === null) {
                    $this->db->transRollback();

                    return ['ok' => false, 'error' => 'Selected customer could not be found.'];
                }
            }

            $driver = strtolower((string) $this->db->DBDriver);
            if ($driver === 'mysqli') {
                $product = $this->db->query(
                    'SELECT id, name, price, stock_quantity FROM products WHERE id = ? FOR UPDATE',
                    [$productId]
                )->getRowArray();
            } else {
                $product = $this->db->table('products')
                    ->select('id, name, price, stock_quantity')
                    ->where('id', $productId)
                    ->get()
                    ->getRowArray();
            }

            if ($product === null) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Selected product could not be found.'];
            }

            $availableStock = (int) $product['stock_quantity'];
            if ($availableStock <= 0) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => esc($product['name']) . ' is currently sold out.'];
            }

            if ($quantity > $availableStock) {
                $this->db->transRollback();
                $unitLabel = $availableStock === 1 ? 'unit is' : 'units are';

                return [
                    'ok'    => false,
                    'error' => "Only {$availableStock} {$unitLabel} available. Please reduce the quantity.",
                ];
            }

            $unitCentavos  = self::decimalToCentavos((string) $product['price']);
            if ($unitCentavos <= 0) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Product price is invalid and cannot be sold.'];
            }

            if ($quantity > intdiv(self::MAX_TOTAL_CENTAVOS, $unitCentavos)) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Sale total exceeds the maximum supported amount (₱99,999,999.99).'];
            }

            $totalCentavos = $unitCentavos * $quantity;
            $totalDecimal  = self::centavosToDecimal($totalCentavos);

            $this->db->query(
                'UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?',
                [$quantity, $productId, $quantity]
            );

            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Inventory changed while processing the sale. Please try again.'];
            }

            if ($afterStockUpdateHook !== null) {
                $afterStockUpdateHook();
            }

            $inserted = $this->db->table('sales')->insert([
                'product_id'  => $productId,
                'customer_id' => $customerId,
                'sold_by'     => $soldByUserId,
                'quantity'    => $quantity,
                'total_price' => $totalDecimal,
                'created_at'  => $saleTimestamp,
            ]);

            if (! $inserted || $this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Unable to record the sale. Inventory was not modified.'];
            }

            $saleId = (int) $this->db->insertID();
            $this->db->transCommit();

            return [
                'ok'              => true,
                'sale_id'         => $saleId,
                'product_id'      => $productId,
                'product_name'    => (string) $product['name'],
                'quantity'        => $quantity,
                'total_price'     => $totalDecimal,
                'remaining_stock' => $availableStock - $quantity,
                'created_at'      => $saleTimestamp,
            ];
        } catch (Throwable $e) {
            if ($this->db->transDepth > 0) {
                $this->db->transRollback();
            }
            log_message('error', 'SaleService::recordSale failed: {message}', ['message' => $e->getMessage()]);

            return ['ok' => false, 'error' => 'An error occurred while recording the sale. Inventory was not modified.'];
        }
    }

    public static function decimalToCentavos(string $amount): int
    {
        $clean = trim($amount);
        if (! preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $clean, $matches)) {
            return 0;
        }

        $pesos    = (int) $matches[1];
        $centavos = (int) str_pad($matches[2] ?? '', 2, '0');

        return ($pesos * 100) + $centavos;
    }

    public static function centavosToDecimal(int $centavos): string
    {
        $whole = intdiv($centavos, 100);
        $cents = $centavos % 100;

        return sprintf('%d.%02d', $whole, $cents);
    }
}
