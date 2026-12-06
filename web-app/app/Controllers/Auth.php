<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\AdminLogModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $model    = new AdminModel();
        $logModel = new AdminLogModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $model->where('username', $username)->first();

        // ❌ FAILED: username doesn't exist
        if (!$admin) {
            $logModel->log('login_failed', 'Attempted login with unknown username: ' . $username, [
                'username' => $username
            ]);

            return redirect()->back()->with('error', 'Invalid Login');
        }

        // ❌ FAILED: wrong password
        if (!password_verify($password, $admin['password'])) {
            $logModel->log('login_failed', 'Incorrect password for user: ' . $username, [
                'admin_id' => $admin['id'],
                'username' => $admin['username']
            ]);

            return redirect()->back()->with('error', 'Invalid Login');
        }

        // ❌ FAILED: inactive account
        if ($admin['status'] != 'active') {
            $logModel->log('login_failed', 'Attempted login to inactive account: ' . $username, [
                'admin_id' => $admin['id'],
                'username' => $admin['username']
            ]);

            return redirect()->back()->with('error', 'Account Inactive');
        }

        // ✅ SUCCESS: set session
        session()->set([
            'admin_id'      => $admin['id'],
            'username'      => $admin['username'],
            'first_name'    => $admin['first_name'],
            'middle_name'   => $admin['middle_name'],
            'last_name'     => $admin['last_name'],
            'role'          => $admin['role'],
            'profile_photo' => $admin['profile_photo'],
            'isLoggedIn'    => true
        ]);

        // ✅ Log successful login
        $logModel->log('login', 'Successful login', [
            'admin_id' => $admin['id'],
            'username' => $admin['username']
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        $logModel = new AdminLogModel();

        // ✅ Log BEFORE destroying the session
        if (session()->get('isLoggedIn')) {
            $logModel->log('logout', 'User logged out');
        }

        session()->destroy();
        return redirect()->to('/login');
    }
}