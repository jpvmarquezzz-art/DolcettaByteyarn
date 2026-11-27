<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function redirectBackWithSafeInput(string $errorMessage = '', array $excludeKeys = ['password', 'password_confirm']): RedirectResponse
    {
        $postData = $this->request->getPost();
        $safeData = [];

        if (is_array($postData)) {
            foreach ($postData as $key => $value) {
                if (in_array((string) $key, $excludeKeys, true)) {
                    continue;
                }
                if ((string) $key === csrf_token()) {
                    continue;
                }
                $safeData[$key] = $value;
            }
        }

        session()->setFlashdata('_ci_old_input', ['post' => $safeData]);

        if ($this->validator !== null) {
            session()->setFlashdata('_ci_validation_errors', $this->validator->getErrors());
        }

        $redirect = redirect()->back();
        if ($errorMessage !== '') {
            $redirect = $redirect->with('error', $errorMessage);
        }

        return $redirect;
    }

    protected function currentStaff(): array
    {
        $session = session();

        return [
            'id'        => (int) $session->get('staff_id'),
            'username'  => (string) $session->get('staff_username'),
            'full_name' => (string) $session->get('staff_full_name'),
            'avatar'    => $session->get('staff_avatar'),
        ];
    }
}
