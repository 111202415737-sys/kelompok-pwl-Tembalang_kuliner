<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = session()->get('role');

        // Redirect to specialized modern dashboards based on role
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        } 
        
        if ($role === 'contributor') {
            return redirect()->to('/contributor/dashboard');
        }

        // Default for visitors or others
        return redirect()->to('/');
    }
}
