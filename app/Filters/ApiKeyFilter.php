<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Guards write endpoints (POST/PUT/DELETE) on the REST API. Read (GET)
 * endpoints stay public since the catalog is public data.
 *
 * Send the key as header: X-API-KEY: <api.key from .env>
 */
class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $expected = env('api.key');
        $provided = $request->getHeaderLine('X-API-KEY');

        if (empty($expected) || !hash_equals($expected, (string) $provided)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'API key tidak valid atau tidak disertakan (header X-API-KEY).',
                    'data'    => null,
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
