<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class RoleController extends BaseController
{
    protected $db;

    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Fetches roles table tracking counts of users attached to each
        $roles = $this->db->table('roles')
            ->select('roles.*, COUNT(users.id) as user_count')
            ->join('users', 'users.role_id = roles.id', 'left')
            ->groupBy('roles.id')
            ->get()
            ->getResultArray();

        return view('admin/roles/index', ['roles' => $roles]);
    }

    public function delete($id)
    {
        // Core validation protection rules
        if ((int)$id === 1) {
            return redirect()->back()->with('error', 'Deleting the standard administrator role template structure is strictly prohibited.');
        }

        // Unassign affected users before deletion
        $this->db->table('users')->where('role_id', $id)->update(['role_id' => null]);
        $this->db->table('roles')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Role removed and structural dependencies safely unassigned.');
    }
    
    // implement additional clean CRUD validation stubs (create, store, edit, update) as needed...
}