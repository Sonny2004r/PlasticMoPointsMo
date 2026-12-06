<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\AdminLogModel;

class Admins extends BaseController
{
    public function index()
    {
        $adminModel = new AdminModel();
        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $adminModel
                ->groupStart()
                    ->like('username', $keyword)
                    ->orLike('first_name', $keyword)
                    ->orLike('last_name', $keyword)
                    ->orLike('role', $keyword)
                ->groupEnd();
        }

        return view('admins/index', [
            'admins' => $adminModel->findAll(),
            'search' => $keyword,
            'title'  => 'Admin Management',
            'css'    => 'admins.css'
        ]);
    }

    public function create()
    {
        return view('admins/create_modal');
    }

    public function createModal()
    {
        return view('admins/create_modal');
    }

    public function store()
    {
        $adminModel = new AdminModel();
        $logModel   = new AdminLogModel();

        $username        = $this->request->getPost('username');
        $password        = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('password_confirm');

        // Username uniqueness
        $existing = $adminModel->where('username', $username)->first();
        if ($existing) {
            return redirect()->back()->withInput()
                ->with('error', 'Username already exists. Please choose a different one.');
        }

        // Password match
        if ($password !== $confirmPassword) {
            return redirect()->back()->withInput()
                ->with('error', 'Passwords do not match.');
        }

        // Password strength
        if (strlen($password) < 8) {
            return redirect()->back()->withInput()
                ->with('error', 'Password must be at least 8 characters.');
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return redirect()->back()->withInput()
                ->with('error', 'Password must contain at least 1 uppercase letter.');
        }
        if (!preg_match('/[a-z]/', $password)) {
            return redirect()->back()->withInput()
                ->with('error', 'Password must contain at least 1 lowercase letter.');
        }
        if (!preg_match('/[0-9]/', $password)) {
            return redirect()->back()->withInput()
                ->with('error', 'Password must contain at least 1 number.');
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return redirect()->back()->withInput()
                ->with('error', 'Password must contain at least 1 special character.');
        }

        // ✅ Insert
        $newId = $adminModel->insert([
            'username'    => $username,
            'password'    => password_hash($password, PASSWORD_DEFAULT),
            'first_name'  => $this->request->getPost('first_name'),
            'middle_name' => $this->request->getPost('middle_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'role'        => $this->request->getPost('role'),
            'status'      => 'active'
        ], true);

        // ✅ Log
        $logModel->log('admin_created',
            'Created new admin account: ' . $username . ' (' . $this->request->getPost('role') . ')',
            [
                'target_admin_id' => $newId,
                'target_username' => $username
            ]);

        return redirect()->to('/admins')
            ->with('success', 'Administrator added successfully.');
    }

    public function edit($id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admins/edit', ['admin' => $admin]);
    }

    public function editModal($id)
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find($id);

        if (!$admin) {
            return "Admin not found.";
        }

        return view('admins/edit_modal', ['admin' => $admin]);
    }

    public function update($id)
    {
        $adminModel = new AdminModel();
        $logModel   = new AdminLogModel();
        $admin      = $adminModel->find($id);

        if (!$admin) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'first_name'  => $this->request->getPost('first_name'),
            'middle_name' => $this->request->getPost('middle_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'role'        => $this->request->getPost('role')
        ];

        // Track changes
        $changes = [];
        if ($admin['first_name'] !== $data['first_name']) $changes[] = 'first name';
        if ($admin['last_name']  !== $data['last_name'])  $changes[] = 'last name';
        if ($admin['role']       !== $data['role'])       $changes[] = 'role';

        // Password change
        $newPassword     = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('password_confirm');
        $currentPassword = $this->request->getPost('current_password');

        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                return redirect()->back()
                    ->with('error', 'Please enter your current password to verify the change.');
            }
            if (!password_verify($currentPassword, $admin['password'])) {
                $logModel->log('password_change_failed',
                    'Failed password change for: ' . $admin['username'] . ' (wrong current password)',
                    [
                        'target_admin_id' => $admin['id'],
                        'target_username' => $admin['username']
                    ]);

                return redirect()->back()
                    ->with('error', 'Current password is incorrect. Please try again.');
            }
            if ($newPassword !== $confirmPassword) {
                return redirect()->back()->with('error', 'New passwords do not match.');
            }
            if (strlen($newPassword) < 8) {
                return redirect()->back()->with('error', 'New password must be at least 8 characters.');
            }
            if (!preg_match('/[A-Z]/', $newPassword)) {
                return redirect()->back()->with('error', 'New password must contain at least 1 uppercase letter.');
            }
            if (!preg_match('/[a-z]/', $newPassword)) {
                return redirect()->back()->with('error', 'New password must contain at least 1 lowercase letter.');
            }
            if (!preg_match('/[0-9]/', $newPassword)) {
                return redirect()->back()->with('error', 'New password must contain at least 1 number.');
            }
            if (!preg_match('/[^A-Za-z0-9]/', $newPassword)) {
                return redirect()->back()->with('error', 'New password must contain at least 1 special character.');
            }
            if ($newPassword === $currentPassword) {
                return redirect()->back()->with('error', 'New password must be different from your current password.');
            }

            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $changes[] = 'password';
        }

        $adminModel->update($id, $data);

        // ✅ Log
        if (!empty($changes)) {
            $logModel->log('admin_updated',
                'Updated admin: ' . $admin['username'] . ' — changed: ' . implode(', ', $changes),
                [
                    'target_admin_id' => $admin['id'],
                    'target_username' => $admin['username']
                ]);
        }

        // If changing own password, log specifically
        if (in_array('password', $changes) && session()->get('admin_id') == $admin['id']) {
            $logModel->log('password_changed', 'User changed their own password');
        }

        return redirect()->to('/admins')
            ->with('success', 'Administrator updated successfully.');
    }

    public function deactivate($id)
    {
        $adminModel = new AdminModel();
        $logModel   = new AdminLogModel();
        $admin      = $adminModel->find($id);

        if (!$admin) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $adminModel->update($id, ['status' => 'inactive']);

        // ✅ Log
        $logModel->log('admin_deactivated',
            'Deactivated admin account: ' . $admin['username'],
            [
                'target_admin_id' => $admin['id'],
                'target_username' => $admin['username']
            ]);

        return redirect()->to('/admins')
            ->with('success', 'Administrator deactivated successfully.');
    }

    public function activate($id)
    {
        $adminModel = new AdminModel();
        $logModel   = new AdminLogModel();
        $admin      = $adminModel->find($id);

        if (!$admin) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $adminModel->update($id, ['status' => 'active']);

        // ✅ Log
        $logModel->log('admin_activated',
            'Activated admin account: ' . $admin['username'],
            [
                'target_admin_id' => $admin['id'],
                'target_username' => $admin['username']
            ]);

        return redirect()->to('/admins')
            ->with('success', 'Administrator activated successfully.');
    }
    // ✅ AJAX method that returns the logs modal content
        public function logsModal()
        {
            $logModel = new AdminLogModel();

            $logs = $logModel->orderBy('created_at', 'DESC')->limit(500)->findAll();

            return view('admins/logs_modal', [
                'logs' => $logs
            ]); 
        }
    
    // ============================================
    // ACTIVITY LOG VIEWER
    // ============================================
    public function logs()
    {
        $logModel = new AdminLogModel();

        $keyword = $this->request->getGet('search');
        $filter  = $this->request->getGet('action');

        if ($keyword) {
            $logModel
                ->groupStart()
                    ->like('username', $keyword)
                    ->orLike('description', $keyword)
                    ->orLike('target_username', $keyword)
                    ->orLike('ip_address', $keyword)
                ->groupEnd();
        }

        if ($filter) {
            $logModel->where('action', $filter);
        }

        $logs = $logModel->orderBy('created_at', 'DESC')->limit(500)->findAll();

        // Distinct actions for the filter dropdown
        $db = \Config\Database::connect();
        $actions = $db->table('admin_logs')
            ->select('action')
            ->distinct()
            ->orderBy('action', 'ASC')
            ->get()->getResultArray();

        return view('admins/logs', [
            'logs'     => $logs,
            'actions'  => $actions,
            'search'   => $keyword,
            'filter'   => $filter,
            'title'    => 'Activity Logs',
            'css'      => 'admins.css'
        ]);
    }
}