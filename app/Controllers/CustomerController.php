<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class CustomerController extends BaseController
{
    public function index(): string
    {
        $search        = trim((string) $this->request->getGet('q'));
        $customerModel = new CustomerModel();
        $customers     = $customerModel->searchForAdmin($search)->paginate(10, 'customers');

        return view('staff/customers/index', [
            'pageTitle' => 'Customers',
            'activeNav' => 'customers',
            'staff'     => $this->currentStaff(),
            'customers' => $customers,
            'pager'     => $customerModel->pager,
            'search'    => $search,
        ]);
    }

    public function create(): string
    {
        return view('staff/customers/form', [
            'pageTitle' => 'Add Customer',
            'activeNav' => 'customers',
            'staff'     => $this->currentStaff(),
            'customer'  => null,
            'isEdit'    => false,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|max_length[100]',
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => 'required|valid_email|max_length[100]',
            ],
            'phone' => [
                'label' => 'Phone Number',
                'rules' => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s()]{0,20}$/]',
                'errors' => [
                    'regex_match' => 'Phone number may only contain digits, spaces, +, -, and parentheses.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted customer fields.');
        }

        $phone = trim((string) $this->request->getPost('phone'));

        try {
            (new CustomerModel())->insert([
                'full_name'  => trim((string) $this->request->getPost('full_name')),
                'email'      => trim((string) $this->request->getPost('email')),
                'phone'      => $phone !== '' ? $phone : null,
                'created_at' => manila_now(),
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Customer insert failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to save customer right now.');
        }

        return redirect()->route('customers')
            ->with('success', 'Customer added.');
    }

    public function edit(int $id): string
    {
        $customerModel = new CustomerModel();
        $customer      = $customerModel->find($id);

        if (! is_array($customer)) {
            throw PageNotFoundException::forPageNotFound('Customer not found.');
        }

        return view('staff/customers/form', [
            'pageTitle' => 'Edit Customer',
            'activeNav' => 'customers',
            'staff'     => $this->currentStaff(),
            'customer'  => $customer,
            'isEdit'    => true,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $customerModel = new CustomerModel();
        $customer      = $customerModel->find($id);

        if (! is_array($customer)) {
            throw PageNotFoundException::forPageNotFound('Customer not found.');
        }

        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|max_length[100]',
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => 'required|valid_email|max_length[100]',
            ],
            'phone' => [
                'label' => 'Phone Number',
                'rules' => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s()]{0,20}$/]',
                'errors' => [
                    'regex_match' => 'Phone number may only contain digits, spaces, +, -, and parentheses.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted customer fields.');
        }

        $phone = trim((string) $this->request->getPost('phone'));

        try {
            $customerModel->update($id, [
                'full_name' => trim((string) $this->request->getPost('full_name')),
                'email'     => trim((string) $this->request->getPost('email')),
                'phone'     => $phone !== '' ? $phone : null,
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Customer update failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to update customer right now.');
        }

        return redirect()->route('customers')
            ->with('success', 'Customer updated successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $customerModel = new CustomerModel();
        $customer      = $customerModel->find($id);

        if (! is_array($customer)) {
            throw PageNotFoundException::forPageNotFound('Customer not found.');
        }

        if ($customerModel->hasSales($id)) {
            return redirect()->route('customers')
                ->with('error', 'Cannot delete "' . $customer['full_name'] . '" because sales history references this customer. Existing transactions must be preserved.');
        }

        try {
            $customerModel->delete($id);
        } catch (DatabaseException) {
            return redirect()->route('customers')
                ->with('error', 'Cannot delete "' . $customer['full_name'] . '" because sales history references this customer.');
        }

        return redirect()->route('customers')
            ->with('success', 'Customer removed.');
    }
}
