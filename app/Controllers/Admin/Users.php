<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\AdminUserModel;
use CodeIgniter\I18n\Time;

class Users extends BaseController
{
    private AdminUserModel $users;

    public function __construct()
    {
        $this->users = new AdminUserModel();
    }

    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));

        if ($search !== '') {
            $this->users
                ->groupStart()
                ->like('username', $search)
                ->orLike('email', $search)
                ->orLike('mobile', $search)
                ->groupEnd();
        }

        $users = $this->users
            ->orderBy('created_at', 'desc')
            ->paginate(10, 'users');

        return view('admin/users/index', [
            'title' => 'Users',
            'active' => 'users',
            'users' => $users,
            'pager' => $this->users->pager,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin/users/create', [
            'title' => 'Create User',
            'active' => 'users',
        ]);
    }

    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => [
                'rules' => 'required|min_length[8]|max_length[20]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,20}$/]',
                'errors' => [
                    'regex_match' => 'Password must include upper, lower, number, and special character.',
                ],
            ],
            'confirm_password' => 'required|matches[password]',
            'gender' => 'required|in_list[male,female,other]',
            'mobile' => [
                'rules' => 'required|regex_match[/^[0-9]{10}$/]',
                'errors' => [
                    'regex_match' => 'Mobile number must be 10 digits.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $password = (string) $this->request->getPost('password');
        $email = strtolower(trim((string) $this->request->getPost('email')));

        $userId = $this->users->insert([
            'username' => trim((string) $this->request->getPost('username')),
            'email' => $email,
            'role' => 'user',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'gender' => $this->request->getPost('gender'),
            'mobile' => $this->request->getPost('mobile'),
            'is_active' => 1,
            'terms_accepted_at' => Time::now()->toDateTimeString(),
            'ip_address' => $this->request->getIPAddress(),
            'email_verified_at' => Time::now()->toDateTimeString(),
        ], true);

        if ($userId === false) {
            $errors = $this->users->errors();
            if ($errors === []) {
                $errors = ['form' => 'Unable to create user due to a database error.'];
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to create user.')
                ->with('errors', $errors);
        }

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User created successfully.');
    }

    public function edit(int $id)
    {
        $user = $this->users->find($id);

        if (! $user) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'User not found.');
        }

        return view('admin/users/edit', [
            'title' => 'Edit User',
            'active' => 'users',
            'user' => $user,
        ]);
    }

    public function update(int $id)
    {
        $user = $this->users->find($id);

        if (! $user) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'User not found.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $emailRule = 'required|valid_email';
        if ($email !== strtolower((string) ($user['email'] ?? ''))) {
            $emailRule .= '|is_unique[users.email]';
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => $emailRule,
            'gender' => 'required|in_list[male,female,other]',
            'mobile' => [
                'rules' => 'required|regex_match[/^[0-9]{10}$/]',
                'errors' => [
                    'regex_match' => 'Mobile number must be 10 digits.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'username' => trim((string) $this->request->getPost('username')),
            'email' => $email,
            'gender' => $this->request->getPost('gender'),
            'mobile' => $this->request->getPost('mobile'),
            'updated_at' => Time::now()->toDateTimeString(),
        ];

        if (! $this->users->update($id, $payload)) {
            $errors = $this->users->errors();
            if ($errors === []) {
                $errors = ['form' => 'Unable to update user due to a database error.'];
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to update user.')
                ->with('errors', $errors);
        }

        $sessionUser = session('user');
        if ($sessionUser && isset($sessionUser['id']) && (int) $sessionUser['id'] === $id) {
            session()->set('user', array_merge($sessionUser, [
                'username' => $payload['username'],
                'email' => $payload['email'],
            ]));
        }

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User updated successfully.');
    }

    public function delete(int $id)
    {
        $sessionUser = session('user');

        if ($sessionUser && isset($sessionUser['id']) && (int) $sessionUser['id'] === $id) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'You cannot delete the account you are currently using.');
        }

        $user = $this->users->find($id);

        if (! $user) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'User not found.');
        }

        $this->users->delete($id);

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User deleted successfully.');
    }
}
