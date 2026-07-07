<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

abstract class BaseApiController extends ResourceController
{
    protected $format = 'json';

    protected function ok($data = null, string $message = 'OK', int $code = 200)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ]);
    }

    /**
     * Named failJson() (not fail()) - ResourceController's ResponseTrait
     * already declares fail() with an incompatible signature.
     */
    protected function failJson(string $message, int $code = 400, $errors = null)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ]);
    }
}
