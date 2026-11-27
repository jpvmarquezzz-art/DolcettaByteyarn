<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\ImageService;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class ProductController extends BaseController
{
    public function index(): string
    {
        $search       = trim((string) $this->request->getGet('q'));
        $productModel = new ProductModel();
        $products     = $productModel->searchForAdmin($search)->paginate(8, 'products');

        return view('staff/products/index', [
            'pageTitle' => 'Products',
            'activeNav' => 'products',
            'staff'     => $this->currentStaff(),
            'products'  => $products,
            'pager'     => $productModel->pager,
            'search'    => $search,
        ]);
    }

    public function create(): string
    {
        return view('staff/products/form', [
            'pageTitle' => 'Add Gelato Product',
            'activeNav' => 'products',
            'staff'     => $this->currentStaff(),
            'product'   => null,
            'isEdit'    => false,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name' => [
                'label' => 'Product Name',
                'rules' => 'required|max_length[100]',
            ],
            'price' => [
                'label' => 'Price',
                'rules' => 'required|regex_match[/^\d{1,8}(?:\.\d{1,2})?$/]|greater_than[0]|less_than_equal_to[99999999.99]',
                'errors' => [
                    'regex_match' => 'Price must be a valid positive peso amount with at most two decimal places.',
                ],
            ],
            'stock_quantity' => [
                'label' => 'Stock Quantity',
                'rules' => 'required|regex_match[/^\d+$/]|less_than_equal_to[2147483647]',
                'errors' => [
                    'regex_match' => 'Stock quantity must be a whole number of 0 or greater.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted product fields.');
        }

        $imagePath    = null;
        $imageService = new ImageService();
        $uploadedFile = $this->request->getFile('image');

        if ($uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $imagePath = $imageService->storeProductImage($uploadedFile);
            } catch (Throwable $e) {
                return $this->redirectBackWithSafeInput($e->getMessage());
            }
        }

        $productModel = new ProductModel();
        $normalizedPrice = sprintf('%.2f', (float) $this->request->getPost('price'));

        $priceInput = trim((string) $this->request->getPost('price'));
        $normalizedPrice = \App\Services\SaleService::centavosToDecimal(
            \App\Services\SaleService::decimalToCentavos($priceInput)
        );

        try {
            $productModel->insert([
                'name'           => trim((string) $this->request->getPost('name')),
                'price'          => $normalizedPrice,
                'stock_quantity' => (int) $this->request->getPost('stock_quantity'),
                'image'          => $imagePath,
                'created_at'     => manila_now(),
            ]);
        } catch (Throwable $e) {
            $imageService->deleteOwnedUpload($imagePath);
            log_message('error', 'Product insert failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to save the product right now.');
        }

        return redirect()->route('products')
            ->with('success', 'Product added to the catalog.');
    }

    public function edit(int $id): string
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! is_array($product)) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        return view('staff/products/form', [
            'pageTitle' => 'Edit Gelato Product',
            'activeNav' => 'products',
            'staff'     => $this->currentStaff(),
            'product'   => $product,
            'isEdit'    => true,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! is_array($product)) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        $rules = [
            'name' => [
                'label' => 'Product Name',
                'rules' => 'required|max_length[100]',
            ],
            'price' => [
                'label' => 'Price',
                'rules' => 'required|regex_match[/^\d{1,8}(?:\.\d{1,2})?$/]|greater_than[0]|less_than_equal_to[99999999.99]',
                'errors' => [
                    'regex_match' => 'Price must be a valid positive peso amount with at most two decimal places.',
                ],
            ],
            'stock_quantity' => [
                'label' => 'Stock Quantity',
                'rules' => 'required|regex_match[/^\d+$/]|less_than_equal_to[2147483647]',
                'errors' => [
                    'regex_match' => 'Stock quantity must be a whole number of 0 or greater.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted product fields.');
        }

        $imageService = new ImageService();
        $oldImage     = $product['image'] ?? null;
        $newImage     = null;
        $uploadedFile = $this->request->getFile('image');

        if ($uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $newImage = $imageService->storeProductImage($uploadedFile);
            } catch (Throwable $e) {
                return $this->redirectBackWithSafeInput($e->getMessage());
            }
        }

        $priceInput = trim((string) $this->request->getPost('price'));
        $normalizedPrice = \App\Services\SaleService::centavosToDecimal(
            \App\Services\SaleService::decimalToCentavos($priceInput)
        );

        try {
            $updated = $productModel->update($id, [
                'name'           => trim((string) $this->request->getPost('name')),
                'price'          => $normalizedPrice,
                'stock_quantity' => (int) $this->request->getPost('stock_quantity'),
                'image'          => $newImage ?? $oldImage,
            ]);

            if (! $updated) {
                $imageService->deleteOwnedUpload($newImage);

                return $this->redirectBackWithSafeInput('Unable to update the product.');
            }
        } catch (Throwable $e) {
            $imageService->deleteOwnedUpload($newImage);
            log_message('error', 'Product update failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to update the product right now.');
        }

        if ($newImage !== null && $oldImage !== $newImage) {
            $imageService->deleteOwnedUpload($oldImage);
        }

        return redirect()->route('products')
            ->with('success', 'Product updated successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! is_array($product)) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        if ($productModel->hasSales($id)) {
            return redirect()->route('products')
                ->with('error', 'Cannot delete "' . $product['name'] . '" because sales history references it. Existing sales records must be preserved.');
        }

        try {
            $productModel->delete($id);
        } catch (DatabaseException $e) {
            return redirect()->route('products')
                ->with('error', 'Cannot delete "' . $product['name'] . '" because sales history references it.');
        }

        (new ImageService())->deleteOwnedUpload($product['image'] ?? null);

        return redirect()->route('products')
            ->with('success', 'Product removed.');
    }
}
