<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminLogModel extends Model
{
    protected $table      = 'admin_logs';
    protected $primaryKey = 'log_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'admin_id',
        'username',
        'action',
        'description',
        'target_admin_id',
        'target_username',
        'ip_address',
        'user_agent',
        'created_at'
    ];

    protected $useTimestamps = false;

    /**
     * Convenience method to write a log entry.
     *
     * @param string $action       e.g. 'login', 'logout', 'password_changed'
     * @param string $description  Human-readable description
     * @param array  $extra        Optional ['target_admin_id' => X, 'target_username' => Y]
     */
    public function log($action, $description = '', $extra = [])
    {
        $session = session();

        // Detect admin from session
        $adminId  = $session->get('admin_id')  ?? null;
        $username = $session->get('username')  ?? $session->get('admin_username') ?? null;

        // Allow override for login-time logging (before session exists)
        if (isset($extra['admin_id']))  $adminId  = $extra['admin_id'];
        if (isset($extra['username']))  $username = $extra['username'];

        $data = [
            'admin_id'         => $adminId,
            'username'         => $username,
            'action'           => $action,
            'description'      => $description,
            'target_admin_id'  => $extra['target_admin_id']  ?? null,
            'target_username'  => $extra['target_username']  ?? null,
            'ip_address'       => service('request')->getIPAddress(),
            'user_agent'       => substr((string) service('request')->getUserAgent(), 0, 250),
            'created_at'       => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }
}