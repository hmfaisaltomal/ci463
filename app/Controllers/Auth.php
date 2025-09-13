<?php 
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

public function loginPost()
{
    $session = session();
    $userModel = new \App\Models\UserModel();

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $userModel->where('username', $username)->first();

    // Plain text comparison instead of password_verify
    if ($user && $password === $user['password']) {
        $session->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'isLoggedIn'=> true
        ]);
        return redirect()->to('/admin/dashboard');
    } else {
        $session->setFlashdata('error', 'Invalid login details');
        return redirect()->back();
    }
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
