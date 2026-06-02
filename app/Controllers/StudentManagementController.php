<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class StudentManagementController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Fetch only records that are assigned a 'student' role (role_id = 3)
        $students = $this->db->table('users')
            ->select('users.*, roles.label as role_label')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('roles.name', 'student')
            ->get()
            ->getResultArray();

        return view('students/index', ['students' => $students]);
    }

    public function show($id)
    {
        // View detailed standalone records
        $student = $this->db->table('users')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Student profile record not found.");
        }

        return view('students/show', ['student' => $student]);
    }
}