<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
            ->where('username', $username)
            ->first();

        if (!$user)
        {
            return redirect()
                ->back()
                ->with('error', 'Username tidak ditemukan');
        }

        if (!password_verify($password, $user['password']))
        {
            return redirect()
                ->back()
                ->with('error', 'Password salah');
        }

        session()->set([
            'user_id' => $user['id'],
            'role_id' => $user['role_id'],
            'fullname' => $user['fullname'],
            'isLoggedIn' => true
        ]);

        if ($user['role_id'] == 1)
        {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
    public function register()
{
    return view('auth/register');
}

public function saveRegister()
{
    $userModel = new UserModel();

    $userModel->save([

        'role_id' => 2,

        'fullname' => $this->request->getPost('fullname'),

        'username' => $this->request->getPost('username'),

        'email' => $this->request->getPost('email'),

        'password' => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        )
    ]);

    return redirect()->to('/login')
        ->with('success','Registrasi berhasil');
    }
}
