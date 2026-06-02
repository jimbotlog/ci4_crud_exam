<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('user')) {
            return $this->redirectBasedOnRole(session()->get('user')['role']);
        }
        return view('auth/login');
    }

    public function authenticate()
    {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $db = \Config\Database::connect();
        
        // JOIN operation pulling roles.name securely alongside user data attributes
        $user = $db->table('users')
                   ->select('users.*, roles.name as role_name')
                   ->join('roles', 'roles.id = users.role_id', 'left')
                   ->where('users.email', $email)
                   ->get()
                   ->getRowArray();

        if ($user) {
            // Note: Support both plain text for testing accounts or password_hash
            if ($password === $user['password'] || password_verify($password, $user['password'])) {
                
                // Strict nesting session requirement from instructions
                $session->set('user', [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role_name'] ?? 'student' // Fallback assignment
                ]);

                return $this->redirectBasedOnRole($user['role_name']);
            }
        }

        return redirect()->back()->with('error', 'Invalid credentials provided.');
    }

    private function redirectBasedOnRole($role)
    {
        return match($role) {
            'admin', 'teacher' => redirect()->to('/dashboard'),
            'student'          => redirect()->to('/student/dashboard'),
            default            => redirect()->to('/login'),
        };
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Step 6 required endpoint method
    public function unauthorized()
    {
        return view('errors/unauthorized');
    }
}