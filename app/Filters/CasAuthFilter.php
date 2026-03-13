<?php

namespace App\Filters;

use App\Libraries\CasService;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CasAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $cas = new CasService();
        $info = $cas->force();

        $userModel = new UserModel();
        $user = $userModel->upsertFromCas($info['uid'], $info['attrs']);

        session()->set('auth', [
            'user_id' => $user['id'],
            'role' => $user['role'] ?? 'user',
            'cas_uid' => $user['cas_uid'],
            'name' => trim(($user['first_name'] ?? '').' '.($user['last_name'] ?? '')),
            'email' => $user['email'] ?? null,
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
