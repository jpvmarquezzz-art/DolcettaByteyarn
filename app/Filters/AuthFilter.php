<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = (int) $session->get('staff_id');

        if ($userId <= 0 || ! $session->get('is_logged_in')) {
            return redirect()->route('login')
                ->with('error', 'Please sign in to access the Dolcetta staff portal.');
        }

        $user = (new UserModel())->find($userId);
        if (! is_array($user)) {
            $session->remove([
                'is_logged_in',
                'staff_id',
                'staff_username',
                'staff_full_name',
                'staff_avatar',
                'pos_submission_tokens',
            ]);
            $session->destroy();

            return redirect()->route('login')
                ->with('error', 'Your staff session is no longer valid. Please sign in again.');
        }

        $session->set([
            'staff_username'  => $user['username'],
            'staff_full_name' => $user['full_name'],
            'staff_avatar'    => $user['avatar'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {

        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Pragma', 'no-cache');
    }
}
