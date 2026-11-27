<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Services\SaleService;
use CodeIgniter\HTTP\RedirectResponse;

class PosController extends BaseController
{
    private const SESSION_TOKENS_KEY = 'pos_submission_tokens';

    public function index(): string
    {
        $productModel  = new ProductModel();
        $customerModel = new CustomerModel();

        $token = $this->issuePosToken();

        return view('staff/pos/index', [
            'pageTitle'   => 'Record Sale',
            'activeNav'   => 'pos',
            'staff'       => $this->currentStaff(),
            'products'    => $productModel->getForPos(),
            'customers'   => $customerModel->getForPos(),
            'posToken'    => $token,
            'saleReceipt' => session()->getFlashdata('sale_receipt'),
        ]);
    }

    public function record(): RedirectResponse
    {
        $submittedToken = trim((string) $this->request->getPost('pos_token'));
        $validTokens    = session()->get(self::SESSION_TOKENS_KEY);

        if (! is_array($validTokens) || $submittedToken === '' || ! in_array($submittedToken, $validTokens, true)) {
            return $this->redirectBackWithSafeInput(
                'This sale form has already been submitted or expired. Please check Sales History before retrying.'
            );
        }

        $rules = [
            'product_id' => [
                'label' => 'Gelato Product',
                'rules' => 'required|is_natural_no_zero',
            ],
            'customer_id' => [
                'label' => 'Customer',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'quantity' => [
                'label' => 'Quantity',
                'rules' => 'required|regex_match[/^[1-9]\d{0,5}$/]',
                'errors' => [
                    'regex_match' => 'Quantity must be a positive whole number.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please select a valid product and positive whole-number quantity.');
        }

        $productId  = (int) $this->request->getPost('product_id');
        $rawCust    = trim((string) $this->request->getPost('customer_id'));
        $customerId = $rawCust === '' ? null : (int) $rawCust;
        $quantity   = (int) $this->request->getPost('quantity');

        $soldById = (int) session()->get('staff_id');

        $result = (new SaleService())->recordSale($productId, $customerId, $soldById, $quantity);

        if (! $result['ok']) {

            return $this->redirectBackWithSafeInput((string) $result['error']);
        }

        $this->consumePosToken($submittedToken);

        return redirect()->route('pos')
            ->with('success', 'Sale #' . $result['sale_id'] . ' recorded successfully.')
            ->with('sale_receipt', [
                'sale_id'         => $result['sale_id'],
                'product_name'    => $result['product_name'],
                'quantity'        => $result['quantity'],
                'total_price'     => $result['total_price'],
                'remaining_stock' => $result['remaining_stock'],
            ]);
    }

    private function issuePosToken(): string
    {
        $tokens   = session()->get(self::SESSION_TOKENS_KEY);
        $tokens   = is_array($tokens) ? $tokens : [];
        $newToken = bin2hex(random_bytes(16));
        $tokens[] = $newToken;

        if (count($tokens) > 5) {
            $tokens = array_slice($tokens, -5);
        }

        session()->set(self::SESSION_TOKENS_KEY, $tokens);

        return $newToken;
    }

    private function consumePosToken(string $token): void
    {
        $tokens = session()->get(self::SESSION_TOKENS_KEY);
        if (! is_array($tokens)) {
            return;
        }

        $remaining = array_values(array_filter(
            $tokens,
            static fn (string $t): bool => ! hash_equals($t, $token)
        ));

        session()->set(self::SESSION_TOKENS_KEY, $remaining);
    }
}
