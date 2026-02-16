<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class Dashboard extends BaseController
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

    public function index()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'bodyClass' => 'dashboard-page',
            'user' => $user,
        ]);
    }

    public function editProfile()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        return view('dashboard/profile', [
            'title' => 'Edit Profile',
            'bodyClass' => 'dashboard-page',
            'user' => $user,
        ]);
    }

    public function updateProfile()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'gender' => 'required|in_list[male,female,other]',
            'mobile' => [
                'rules' => 'required|regex_match[/^[0-9]{10}$/]',
                'errors' => [
                    'regex_match' => 'Mobile number must be 10 digits.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'username' => trim((string) $this->request->getPost('username')),
            'gender' => $this->request->getPost('gender'),
            'mobile' => $this->request->getPost('mobile'),
        ];

        $this->users->update($user['id'], $payload);

        $session = session();
        $session->set('user', array_merge($session->get('user'), [
            'username' => $payload['username'],
        ]));

        return redirect()->to('profile')->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        return view('dashboard/change_password', [
            'title' => 'Change Password',
            'bodyClass' => 'dashboard-page',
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

        return redirect()->to('change-password')->with('success', 'Password changed successfully.');
    }

    public function avatar()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        return view('dashboard/avatar', [
            'title' => 'Upload Avatar',
            'bodyClass' => 'dashboard-page',
            'user' => $user,
        ]);
    }

    public function uploadAvatar()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Your session has expired.');
        }

        $rules = [
            'avatar' => [
                'rules' => 'uploaded[avatar]|max_size[avatar,2048]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'uploaded' => 'Please select an image to upload.',
                    'is_image' => 'The selected file must be an image.',
                    'mime_in' => 'Supported formats: JPG, PNG, WebP.',
                    'max_size' => 'Avatar must be 2MB or less.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('avatar');
        $filename = $file->getRandomName();

        $targetDir = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $file->move($targetDir, $filename);

        if (! empty($user['avatar'])) {
            $oldPath = $targetDir . DIRECTORY_SEPARATOR . $user['avatar'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $this->users->update($user['id'], [
            'avatar' => $filename,
            'updated_at' => Time::now()->toDateTimeString(),
        ]);

        $session = session();
        $session->set('user', array_merge($session->get('user'), [
            'avatar' => $filename,
        ]));

        return redirect()->to('avatar')->with('success', 'Avatar updated successfully.');
    }
}
