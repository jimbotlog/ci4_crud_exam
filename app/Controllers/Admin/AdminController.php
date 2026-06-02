<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class UserAdminController extends BaseController
{
    protected $db;

    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $users = $this->db->table('users')
            ->select('users.*, roles.label as role_label')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->get()
            ->getResultArray();

        $roles = $this->db->table('roles')->get()->getResultArray();

        return view('admin/users/index', ['users' => $users, 'roles' => $roles]);
    }

    public function assignRole($id)
    {
        // Block administrators from accidentally logging themselves out
        if ((int)$id === (int)session('user')['id']) {
            return redirect()->back()->with('error', 'You cannot alter or demote your own active structural system admin privileges.');
        }

        $roleId = $this->request->getPost('role_id');
        
        $this->db->table('users')
            ->where('id', $id)
            ->update(['role_id' => $roleId]);

        return redirect()->back()->with('success', 'User system access matrix updated successfully. Scope changes take effect on next standard session reload.');
    }
}