<?php

namespace App\Filters;

use App\Models\RememberTokenModel;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Restores a logged-out session from the "remember me" cookie pair
 * (selector/validator) before the request reaches the controller, so a
 * returning visitor is transparently logged back in on any page.
 */
class RememberMeFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if ($session->has('user_id')) {
            return;
        }

        $selector  = $request->getCookie('remember_selector');
        $validator = $request->getCookie('remember_validator');

        if (!$selector || !$validator) {
            return;
        }

        $tokenModel = new RememberTokenModel();
        $tokenRow   = $tokenModel->findValidBySelector($selector);

        if (!$tokenRow || !hash_equals($tokenRow['hashed_validator'], hash('sha256', $validator))) {
            return;
        }

        $userModel = (new UserModel())->find($tokenRow['user_id']);

        if (!$userModel || !$userModel['is_active']) {
            return;
        }

        $session->set([
            'user_id'      => $userModel['id'],
            'username'     => $userModel['username'],
            'email'        => $userModel['email'],
            'role'         => $userModel['role'],
            'is_logged_in' => true,
        ]);

        // Rotate the token: a used selector/validator pair should not be replayable.
        $tokenModel->deleteBySelector($selector);
        [$newSelector, $newValidator] = $tokenModel->issueToken($userModel['id']);

        $response = service('response');
        $expiry   = 30 * DAY;
        $response->setCookie('remember_selector', $newSelector, $expiry);
        $response->setCookie('remember_validator', $newValidator, $expiry);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
