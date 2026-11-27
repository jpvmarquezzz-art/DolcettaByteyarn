<?php

namespace App\Database\Seeds;

use App\Services\SaleService;
use CodeIgniter\Database\Seeder;

class DolcettaSeeder extends Seeder
{
    public function run(): void
    {
        $now = manila_now();

        if ($this->db->table('users')->countAllResults() > 0) {
            return;
        }

        $this->db->table('users')->insertBatch([
            [
                'username'   => 'admin',
                'full_name'  => 'Elena Navarro',
                'password'   => password_hash('Dolcetta2026!', PASSWORD_DEFAULT),
                'avatar'     => null,
                'created_at' => $now,
            ],
            [
                'username'   => 'marco',
                'full_name'  => 'Marco Villanueva',
                'password'   => password_hash('Scoop2026!', PASSWORD_DEFAULT),
                'avatar'     => null,
                'created_at' => $now,
            ],
        ]);

        $adminRow = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();
        $adminId  = (int) $adminRow['id'];

        $products = [
            [
                'name'           => 'Pistachio Gelato — Single Cup',
                'price'          => '185.00',
                'stock_quantity' => 20,
                'image'          => 'assets/images/products/pistachio.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Strawberry Gelato — Single Cup',
                'price'          => '165.00',
                'stock_quantity' => 15,
                'image'          => 'assets/images/products/strawberry.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Dark Chocolate Gelato — Single Cup',
                'price'          => '175.00',
                'stock_quantity' => 25,
                'image'          => 'assets/images/products/dark-chocolate.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Vanilla Bean Gelato — Single Cup',
                'price'          => '155.00',
                'stock_quantity' => 4,
                'image'          => 'assets/images/products/vanilla-bean.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Mango Sorbetto — Single Cup',
                'price'          => '160.00',
                'stock_quantity' => 3,
                'image'          => 'assets/images/products/mango.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Cookies & Cream Gelato — Single Cup',
                'price'          => '170.00',
                'stock_quantity' => 0,
                'image'          => 'assets/images/products/cookies-cream.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Salted Caramel Gelato — Single Cup',
                'price'          => '180.00',
                'stock_quantity' => 12,
                'image'          => 'assets/images/products/salted-caramel.jpg',
                'created_at'     => $now,
            ],
            [
                'name'           => 'Raspberry Swirl Gelato — Single Cup',
                'price'          => '175.00',
                'stock_quantity' => 5,
                'image'          => 'assets/images/products/raspberry-swirl.jpg',
                'created_at'     => $now,
            ],
        ];
        $this->db->table('products')->insertBatch($products);

        $customers = [
            [
                'full_name'  => 'Sofia Reyes',
                'email'      => 'sofia.reyes@example.com',
                'phone'      => '+63 917 555 0101',
                'created_at' => $now,
            ],
            [
                'full_name'  => 'Mateo Santos',
                'email'      => 'mateo.santos@example.com',
                'phone'      => '09185550102',
                'created_at' => $now,
            ],
            [
                'full_name'  => 'Camille Mendoza',
                'email'      => 'camille.mendoza@example.com',
                'phone'      => '+63 920 555 0103',
                'created_at' => $now,
            ],
            [
                'full_name'  => 'Rafael Bautista',
                'email'      => 'rafael.bautista@example.com',
                'phone'      => '09275550104',
                'created_at' => $now,
            ],
            [
                'full_name'  => 'Lucia Fernandez',
                'email'      => 'lucia.fernandez@example.com',
                'phone'      => '09195550105',
                'created_at' => $now,
            ],
        ];
        $this->db->table('customers')->insertBatch($customers);

        $productRows = $this->db->table('products')->get()->getResultArray();
        $productByName = [];
        foreach ($productRows as $row) {
            $productByName[$row['name']] = (int) $row['id'];
        }

        $customerRows = $this->db->table('customers')->get()->getResultArray();
        $customerByEmail = [];
        foreach ($customerRows as $row) {
            $customerByEmail[$row['email']] = (int) $row['id'];
        }

        $saleService = new SaleService($this->db);

        $tz   = new \DateTimeZone('Asia/Manila');
        $base = new \DateTimeImmutable('now', $tz);

        $sampleSales = [
            [
                'product_id'  => $productByName['Pistachio Gelato — Single Cup'],
                'customer_id' => $customerByEmail['sofia.reyes@example.com'],
                'quantity'    => 2,
                'created_at'  => $base->modify('-45 minutes')->format('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => $productByName['Strawberry Gelato — Single Cup'],
                'customer_id' => null,
                'quantity'    => 1,
                'created_at'  => $base->modify('-30 minutes')->format('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => $productByName['Dark Chocolate Gelato — Single Cup'],
                'customer_id' => $customerByEmail['mateo.santos@example.com'],
                'quantity'    => 3,
                'created_at'  => $base->modify('-18 minutes')->format('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => $productByName['Salted Caramel Gelato — Single Cup'],
                'customer_id' => $customerByEmail['camille.mendoza@example.com'],
                'quantity'    => 1,
                'created_at'  => $base->modify('-8 minutes')->format('Y-m-d H:i:s'),
            ],
        ];

        foreach ($sampleSales as $sale) {
            $saleService->recordSale(
                $sale['product_id'],
                $sale['customer_id'],
                $adminId,
                $sale['quantity'],
                $sale['created_at']
            );
        }
    }
}
