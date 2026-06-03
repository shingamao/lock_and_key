<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class LoginController extends BaseController
{
    public function index()
    {
        // If already logged in, redirect directly to dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('login');
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $user = $model->where('email', $email)->first();

        if ($user) {
            $pass = $user['password'];
            // Check if typed password matches database hash
            if (password_verify($password, $pass)) {
                $sessionData = [
                    'id'         => $user['id'],
                    'email'      => $user['email'],
                    'isLoggedIn' => true
                ];
                $session->set($sessionData);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Wrong Password entered.');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Email address not found.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}