<?php

namespace App\Controllers;

use App\Models\UserModel;

class DevAuthController extends BaseController
{
    public function loginForm()
    {
        return view('dev/login');
    }

    public function login()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));

        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Utilisateur introuvable.');
        }

        session()->set('auth', [
            'user_id'  => $user['id'],
            'role'     => $user['role'] ?? 'user',
            'username' => $user['username'] ?? null,
            'name'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
            'email'    => $user['email'] ?? null,
            'dev_mode' => true,
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/dev/login');
    }
}
