<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class UserAdminController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Fetch all system users and join their matching role entries
        $users = $this->db->table('users')
            ->select('users.*, roles.label as role_label')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->get()
            ->getResultArray();

        // Fetch all available roles to populate the dropdown switcher form
        $roles = $this->db->table('roles')->get()->getResultArray();

        return view('admin/users/index', [
            'users' => $users,
            'roles' => $roles
        ]);
    }

    public function assignRole($userId)
    {
        $roleId = $this->request->getPost('role_id');

        if (!$roleId) {
            return redirect()->back()->with('error', 'Please select a valid role option.');
        }

        // Update the user's role authorization key dynamically
        $this->db->table('users')
            ->where('id', $userId)
            ->update(['role_id' => $roleId]);

        return redirect()->to('admin/users')->with('success', 'User access permissions updated successfully.');
    }
}