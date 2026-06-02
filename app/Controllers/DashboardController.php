<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        // Restrict view access parameters strictly to active sessions
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        $userSession = session()->get('user');
        $db = \Config\Database::connect();

        // Pull full user table profile details to display on their home dashboard
        $userData = $db->table('users')
                       ->where('id', $userSession['id'])
                       ->get()
                       ->getRowArray();

        return view('dashboard/index', ['user' => $userData]);
    }
}