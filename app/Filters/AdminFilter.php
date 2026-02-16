<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $sessionUser = $session->get('user');

        if (! $sessionUser || ! isset($sessionUser['id'])) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to continue.');
        }

        $role = $sessionUser['role'] ?? null;

        if (! $role) {
            $dbUser = (new UserModel())->find($sessionUser['id']);
            $role = $dbUser['role'] ?? null;

            if ($role) {
                $session->set('user', array_merge($sessionUser, [
                    'role' => $role,
                ]));
            }
        }

        if ($role !== 'admin') {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'You do not have access to that page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed.
    }
}
