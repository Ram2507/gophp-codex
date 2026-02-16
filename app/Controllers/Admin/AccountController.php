<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class AccountController extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    private function currentUser(): ?array
    {
        $sessionUser = session('user');

        if (! $sessionUser || ! isset($sessionUser['id'])) {
            return null;
        }

        return $this->users->find($sessionUser['id']);
    }

    public function changePassword()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        return view('admin/account/change_password', [
            'title' => 'Change Password',
            'active' => '',
            'user' => $user,
        ]);
    }

    public function changePasswordPost()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        $rules = [
            'current_password' => 'required',
            'new_password' => [
                'rules' => 'required|min_length[8]|max_length[20]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,20}$/]',
                'errors' => [
                    'regex_match' => 'Password must include upper, lower, number, and special character.',
                ],
            ],
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = (string) $this->request->getPost('current_password');

        if (! password_verify($currentPassword, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('errors', [
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $this->users->update($user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
            'updated_at' => Time::now()->toDateTimeString(),
        ]);

        return redirect()->to(site_url('admin/change-password'))
            ->with('success', 'Password changed successfully.');
    }
}
