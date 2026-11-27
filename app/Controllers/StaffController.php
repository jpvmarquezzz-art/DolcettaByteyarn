<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Services\ImageService;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class StaffController extends BaseController
{
    public function index(): string
    {
        $search    = trim((string) $this->request->getGet('q'));
        $userModel = new UserModel();
        $users     = $userModel->searchForAdmin($search)->paginate(10, 'staff');

        return view('staff/staff/index', [
            'pageTitle' => 'Staff Accounts',
            'activeNav' => 'staff',
            'staff'     => $this->currentStaff(),
            'users'     => $users,
            'pager'     => $userModel->pager,
            'search'    => $search,
        ]);
    }

    public function create(): string
    {
        return view('staff/staff/form', [
            'pageTitle' => 'Add Staff Member',
            'activeNav' => 'staff',
            'staff'     => $this->currentStaff(),
            'member'    => null,
            'isEdit'    => false,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username]',
                'errors' => [
                    'is_unique' => 'That username is already taken by another staff account.',
                ],
            ],
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|max_length[100]',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]|max_length[128]',
            ],
            'password_confirm' => [
                'label' => 'Confirm Password',
                'rules' => 'required|matches[password]',
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted staff fields.');
        }

        $avatarPath   = null;
        $imageService = new ImageService();
        $uploadedFile = $this->request->getFile('avatar');

        if ($uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $avatarPath = $imageService->storeAvatarImage($uploadedFile);
            } catch (Throwable $e) {
                return $this->redirectBackWithSafeInput($e->getMessage());
            }
        }

        $userModel = new UserModel();

        try {
            $userModel->insert([
                'username'   => trim((string) $this->request->getPost('username')),
                'full_name'  => trim((string) $this->request->getPost('full_name')),
                'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'avatar'     => $avatarPath,
                'created_at' => manila_now(),
            ]);
        } catch (DatabaseException $e) {
            $imageService->deleteOwnedUpload($avatarPath);
            if ($e->getCode() === 1062) {
                return $this->redirectBackWithSafeInput('That username is already taken.');
            }
            log_message('error', 'Staff insert failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to create staff account right now.');
        } catch (Throwable $e) {
            $imageService->deleteOwnedUpload($avatarPath);
            log_message('error', 'Staff insert failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to create staff account right now.');
        }

        return redirect()->route('staff')
            ->with('success', 'Staff account created.');
    }

    public function edit(int $id): string
    {
        $userModel = new UserModel();
        $member    = $userModel->find($id);

        if (! is_array($member)) {
            throw PageNotFoundException::forPageNotFound('Staff account not found.');
        }

        return view('staff/staff/form', [
            'pageTitle' => 'Edit Staff Member',
            'activeNav' => 'staff',
            'staff'     => $this->currentStaff(),
            'member'    => $member,
            'isEdit'    => true,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $member    = $userModel->find($id);

        if (! is_array($member)) {
            throw PageNotFoundException::forPageNotFound('Staff account not found.');
        }

        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');
        $changingPass    = ($password !== '' || $passwordConfirm !== '');

        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => "required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
                'errors' => [
                    'is_unique' => 'That username is already taken by another staff account.',
                ],
            ],
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|max_length[100]',
            ],
        ];

        if ($changingPass) {
            $rules['password'] = [
                'label' => 'New Password',
                'rules' => 'required|min_length[8]|max_length[128]',
            ];
            $rules['password_confirm'] = [
                'label' => 'Confirm New Password',
                'rules' => 'required|matches[password]',
            ];
        }

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please correct the highlighted staff fields.');
        }

        $imageService = new ImageService();
        $oldAvatar    = $member['avatar'] ?? null;
        $newAvatar    = null;
        $uploadedFile = $this->request->getFile('avatar');

        if ($uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $newAvatar = $imageService->storeAvatarImage($uploadedFile);
            } catch (Throwable $e) {
                return $this->redirectBackWithSafeInput($e->getMessage());
            }
        }

        $updateData = [
            'username'  => trim((string) $this->request->getPost('username')),
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'avatar'    => $newAvatar ?? $oldAvatar,
        ];

        if ($changingPass) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            $updated = $userModel->update($id, $updateData);
            if (! $updated) {
                $imageService->deleteOwnedUpload($newAvatar);

                return $this->redirectBackWithSafeInput('Unable to update staff account.');
            }
        } catch (DatabaseException $e) {
            $imageService->deleteOwnedUpload($newAvatar);
            if ($e->getCode() === 1062) {
                return $this->redirectBackWithSafeInput('That username is already taken.');
            }
            log_message('error', 'Staff update failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to update staff account right now.');
        } catch (Throwable $e) {
            $imageService->deleteOwnedUpload($newAvatar);
            log_message('error', 'Staff update failed: {message}', ['message' => $e->getMessage()]);

            return $this->redirectBackWithSafeInput('Unable to update staff account right now.');
        }

        if ($newAvatar !== null && $oldAvatar !== $newAvatar) {
            $imageService->deleteOwnedUpload($oldAvatar);
        }

        if ($id === (int) session()->get('staff_id')) {
            session()->set([
                'staff_username'  => $updateData['username'],
                'staff_full_name' => $updateData['full_name'],
                'staff_avatar'    => $updateData['avatar'],
            ]);
        }

        return redirect()->route('staff')
            ->with('success', 'Staff account updated.');
    }

    public function delete(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $member    = $userModel->find($id);

        if (! is_array($member)) {
            throw PageNotFoundException::forPageNotFound('Staff account not found.');
        }

        if ($id === (int) session()->get('staff_id')) {
            return redirect()->route('staff')
                ->with('error', 'You cannot delete your own currently signed-in account.');
        }

        if ($userModel->countAllStaff() <= 1) {
            return redirect()->route('staff')
                ->with('error', 'Cannot delete the final staff account. Dolcetta requires at least one staff account.');
        }

        if ($userModel->hasSales($id)) {
            return redirect()->route('staff')
                ->with('error', 'Cannot delete "' . $member['full_name'] . '" because recorded sales transactions reference this staff member.');
        }

        try {
            $userModel->delete($id);
        } catch (DatabaseException) {
            return redirect()->route('staff')
                ->with('error', 'Cannot delete "' . $member['full_name'] . '" because recorded sales transactions reference this staff member.');
        }

        (new ImageService())->deleteOwnedUpload($member['avatar'] ?? null);

        return redirect()->route('staff')
            ->with('success', 'Staff account removed.');
    }
}
