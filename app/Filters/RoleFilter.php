<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $allowed = [];
        foreach ((array) $arguments as $argument) {
            $allowed = array_merge($allowed, explode(',', (string) $argument));
        }

        $shieldUser = auth('session')->user();
        if ($shieldUser && $allowed !== [] && $shieldUser->inGroup(...$allowed)) {
            return null;
        }

        return service('response')->setStatusCode(403)->setBody(view('errors/no_access'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
