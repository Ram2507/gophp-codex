<?php

namespace App\Controllers;

use App\Models\PasswordResetModel;
use App\Models\UserActivationModel;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;
use Config\Services;

class AuthController extends BaseController
{
    private UserModel $users;
    private UserActivationModel $activations;
    private PasswordResetModel $passwordResets;

    public function __construct()
    {
        $this->users = new UserModel();
        $this->activations = new UserActivationModel();
        $this->passwordResets = new PasswordResetModel();
    }

    public function register(): string
    {
        return view('auth/register', [
            'title' => 'Create Account',
            'bodyClass' => 'auth-page',
        ]);
    }

    public function registerPost()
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
            'accept_terms' => [
                'rules' => 'required|in_list[1]',
                'errors' => [
                    'required' => 'You must accept the terms and conditions.',
                    'in_list' => 'You must accept the terms and conditions.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $password = $this->request->getPost('password');
        $email = strtolower(trim((string) $this->request->getPost('email')));

        $userData = [
            'username' => trim((string) $this->request->getPost('username')),
            'email' => $email,
            'role' => 'user',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'gender' => $this->request->getPost('gender'),
            'mobile' => $this->request->getPost('mobile'),
            'is_active' => 0,
            'terms_accepted_at' => Time::now()->toDateTimeString(),
            'ip_address' => $this->request->getIPAddress(),
        ];

        $userId = $this->users->insert($userData, true);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $this->activations->insert([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'expires_at' => Time::now()->addDays(1)->toDateTimeString(),
            'created_at' => Time::now()->toDateTimeString(),
        ]);

        $activationLink = site_url('activate?token=' . $rawToken);

        $emailService = Services::email();
        $emailService->setFrom('no-reply@gophp.local', 'GoPHP');
        $emailService->setTo($email);
        $emailService->setSubject('Activate your GoPHP account');
        $emailService->setMailType('html');
        $emailService->setMessage(view('emails/activate', [
            'username' => $userData['username'],
            'activationLink' => $activationLink,
        ]));

        if (! $emailService->send()) {
            log_message('error', $emailService->printDebugger(['headers']));
        }

        return redirect()->to('login')
            ->with('success', 'Account created. Please check your email for the activation link.');
    }

    public function activate()
    {
        $token = $this->request->getGet('token');

        if (! $token) {
            return redirect()->to('login')->with('error', 'Activation link is missing.');
        }

        $activation = $this->activations->findValidToken(hash('sha256', $token));

        if (! $activation) {
            return redirect()->to('login')->with('error', 'Activation link is invalid or expired.');
        }

        $this->users->update($activation['user_id'], [
            'is_active' => 1,
            'email_verified_at' => Time::now()->toDateTimeString(),
        ]);

        $this->activations->update($activation['id'], [
            'used_at' => Time::now()->toDateTimeString(),
        ]);

        return redirect()->to('login')->with('success', 'Your account is now active. Please log in.');
    }

    public function login(): string
    {
        return view('auth/login', [
            'title' => 'Login',
            'bodyClass' => 'auth-page',
        ]);
    }

    public function loginPost()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $user = $this->users->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Please activate your account first.');
        }

        $session = session();
        $session->regenerate();
        $session->set('user', [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'avatar' => $user['avatar'],
            'role' => $user['role'] ?? 'user',
        ]);

        $this->users->update($user['id'], [
            'last_login_at' => Time::now()->toDateTimeString(),
        ]);

        $target = ($user['role'] ?? 'user') === 'admin' ? 'admin' : 'dashboard';

        return redirect()->to($target)->with('success', 'Welcome back, ' . $user['username'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login')->with('success', 'You have been logged out.');
    }

    public function forgotPassword(): string
    {
        return view('auth/forgot_password', [
            'title' => 'Forgot Password',
            'bodyClass' => 'auth-page',
        ]);
    }

    public function forgotPasswordPost()
    {
        $rules = [
            'email' => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user = $this->users->findByEmail($email);

        if ($user && (int) $user['is_active'] === 1) {
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);

            $this->passwordResets->insert([
                'user_id' => $user['id'],
                'token_hash' => $tokenHash,
                'expires_at' => Time::now()->addHours(2)->toDateTimeString(),
                'created_at' => Time::now()->toDateTimeString(),
            ]);

            $resetLink = site_url('reset-password?token=' . $rawToken);

            $emailService = Services::email();
            $emailService->setFrom('no-reply@gophp.local', 'GoPHP');
            $emailService->setTo($email);
            $emailService->setSubject('Reset your GoPHP password');
            $emailService->setMailType('html');
            $emailService->setMessage(view('emails/reset', [
                'username' => $user['username'],
                'resetLink' => $resetLink,
            ]));

            if (! $emailService->send()) {
                log_message('error', $emailService->printDebugger(['headers']));
            }
        }

        return redirect()->to('forgot-password')->with('success', 'If an account exists, a reset link has been sent.');
    }

    public function resetPassword()
    {
        $token = $this->request->getGet('token');

        if (! $token) {
            return redirect()->to('forgot-password')->with('error', 'Reset link is missing or invalid.');
        }

        $reset = $this->passwordResets->findValidToken(hash('sha256', $token));

        if (! $reset) {
            return redirect()->to('forgot-password')->with('error', 'Reset link is invalid or expired.');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Password',
            'bodyClass' => 'auth-page',
            'token' => $token,
        ]);
    }

    public function resetPasswordPost()
    {
        $token = $this->request->getPost('token');

        if (! $token) {
            return redirect()->to('forgot-password')->with('error', 'Reset token is missing.');
        }

        $reset = $this->passwordResets->findValidToken(hash('sha256', $token));

        if (! $reset) {
            return redirect()->to('forgot-password')->with('error', 'Reset link is invalid or expired.');
        }

        $rules = [
            'password' => [
                'rules' => 'required|min_length[8]|max_length[20]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,20}$/]',
                'errors' => [
                    'regex_match' => 'Password must include upper, lower, number, and special character.',
                ],
            ],
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->users->update($reset['user_id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        $this->passwordResets->update($reset['id'], [
            'used_at' => Time::now()->toDateTimeString(),
        ]);

        return redirect()->to('login')->with('success', 'Password updated. Please log in.');
    }
}
