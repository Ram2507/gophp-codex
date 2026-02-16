<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\AdminUserCrudModel;
use CodeIgniter\I18n\Time;
use Throwable;

class UserCrudController extends BaseController
{
    private AdminUserCrudModel $users;

    public function __construct()
    {
        $this->users = new AdminUserCrudModel();
    }

    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $query = $this->users;

        if ($search !== '') {
            $query
                ->groupStart()
                ->like('username', $search)
                ->orLike('email', $search)
                ->orLike('mobile', $search)
                ->groupEnd();
        }

        $users = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10, 'users');

        return view('admin/user_crud/index', [
            'title' => 'Users',
            'active' => 'users',
            'users' => $users,
            'pager' => $this->users->pager,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin/user_crud/create', [
            'title' => 'Create User',
            'active' => 'users',
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->createRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        if ($this->users->emailExists($email)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['email' => 'This email address is already in use.']);
        }

        $payload = $this->users->sanitizePayload([
            'username' => trim((string) $this->request->getPost('username')),
            'email' => $email,
            'role' => 'user',
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'gender' => (string) $this->request->getPost('gender'),
            'mobile' => (string) preg_replace('/\D+/', '', (string) $this->request->getPost('mobile')),
            'is_active' => 1,
            'terms_accepted_at' => Time::now()->toDateTimeString(),
            'ip_address' => (string) ($this->request->getIPAddress() ?: '127.0.0.1'),
            'email_verified_at' => Time::now()->toDateTimeString(),
        ]);

        $userId = false;

        try {
            $userId = $this->users->insert($payload, true);
        } catch (Throwable $exception) {
            log_message('error', 'Admin user create failed: {message}', ['message' => $exception->getMessage()]);
        }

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

        return view('admin/user_crud/edit', [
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

        if (! $this->validate($this->updateRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        if ($this->users->emailExists($email, $id)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['email' => 'This email address is already in use.']);
        }

        $payload = $this->users->sanitizePayload([
            'username' => trim((string) $this->request->getPost('username')),
            'email' => $email,
            'gender' => (string) $this->request->getPost('gender'),
            'mobile' => (string) preg_replace('/\D+/', '', (string) $this->request->getPost('mobile')),
            'updated_at' => Time::now()->toDateTimeString(),
        ]);

        $updated = false;

        try {
            $updated = $this->users->update($id, $payload);
        } catch (Throwable $exception) {
            log_message('error', 'Admin user update failed: {message}', ['message' => $exception->getMessage()]);
        }

        if (! $updated) {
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
                'username' => $payload['username'] ?? $sessionUser['username'],
                'email' => $payload['email'] ?? $sessionUser['email'],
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

        if (! $this->users->delete($id)) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'Unable to delete user.');
        }

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User deleted successfully.');
    }

    private function createRules(): array
    {
        return [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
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
    }

    private function updateRules(): array
    {
        return [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'gender' => 'required|in_list[male,female,other]',
            'mobile' => [
                'rules' => 'required|regex_match[/^[0-9]{10}$/]',
                'errors' => [
                    'regex_match' => 'Mobile number must be 10 digits.',
                ],
            ],
        ];
    }
}
