<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string
    {
        $loggedOut = $this->request->getGet('logged_out') === '1';

        return view('auth/login', [
            'pageTitle' => 'Staff Login — Dolcetta',
            'loggedOut' => $loggedOut,
        ]);
    }

    public function authenticate(): RedirectResponse
    {
        $rules = [
            'username' => 'required|max_length[50]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return $this->redirectBackWithSafeInput('Please enter both your username and password.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByUsername($username);

        if ($user === null || ! password_verify($password, (string) $user['password'])) {
            return $this->redirectBackWithSafeInput('Invalid username or password.');
        }

        $session = session();
        $session->regenerate(true);

        $session->set([
            'is_logged_in'    => true,
            'staff_id'        => (int) $user['id'],
            'staff_username'  => (string) $user['username'],
            'staff_full_name' => (string) $user['full_name'],
            'staff_avatar'    => $user['avatar'],
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Welcome back, ' . $user['full_name'] . '.');
    }

    public function logout(): RedirectResponse
    {
        session()->remove([
            'is_logged_in',
            'staff_id',
            'staff_username',
            'staff_full_name',
            'staff_avatar',
            'pos_submission_tokens',
        ]);
        session()->destroy();

        return redirect()->to(route_to('login') . '?logged_out=1');
    }
}
