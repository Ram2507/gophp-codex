<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        $sessionUser = session('user');
        $user = null;
        $db = db_connect();
        $hasIsActive = $db->fieldExists('is_active', 'users');
        $hasRole = $db->fieldExists('role', 'users');
        $totalUsers = (int) $this->users->builder()->countAllResults();
        $activeUsers = $hasIsActive
            ? (int) $this->users->builder()->where('is_active', 1)->countAllResults()
            : 0;
        $inactiveUsers = $hasIsActive
            ? (int) $this->users->builder()->where('is_active', 0)->countAllResults()
            : 0;
        $adminUsers = $hasRole
            ? (int) $this->users->builder()->where('role', 'admin')->countAllResults()
            : 0;

        if ($sessionUser && isset($sessionUser['id'])) {
            $user = $this->users->find($sessionUser['id']);
        }

        return view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'active' => 'dashboard',
            'user' => $user,
            'stats' => [
                'totalUsers' => $totalUsers,
                'activeUsers' => $activeUsers,
                'inactiveUsers' => $inactiveUsers,
                'adminUsers' => $adminUsers,
            ],
        ]);
    }
}
