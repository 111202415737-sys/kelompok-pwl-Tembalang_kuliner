<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Simple per-IP rate limit for the public REST API: 60 requests / minute.
 */
class ApiThrottleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $throttler = service('throttler');

        // Cache keys can't contain ":" etc., which raw IPv6 addresses (e.g. "::1") do.
        $key = md5($request->getIPAddress());

        if (!$throttler->check($key, 60, MINUTE)) {
            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terlalu banyak permintaan. Coba lagi dalam beberapa saat.',
                    'data'    => null,
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
