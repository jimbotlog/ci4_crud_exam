<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends BaseController
{
    // 1. Display the Login Form view
    public function login()
    {
        // If the user is already logged in, redirect them straight to the profile page
        if (session()->get('user')) {
            return redirect()->to('/profile');
        }
        return view('auth/login');
    }

    // 2. Process the Login Form Submission
    public function authenticate()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Look for the user in the database by email
        $user = $model->where('email', $email)->first();

        if ($user) {
            // Verify password (supports plain text or hashed password checking)
            $passwordCheck = ($password === $user['password'] || password_verify($password, $user['password']));
            
            if ($passwordCheck) {
                // Set the session array data required by your Profile filter
                $session->set('user', [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email']
                ]);
                return redirect()->to('/profile');
            }
        }

        // If credentials match fails, return back with an error alert flag
        return redirect()->back()->with('error', 'Invalid login email or password parameters.');
    }

    // 3. Log Out and clear session structures
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}