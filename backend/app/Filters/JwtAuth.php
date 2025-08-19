<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        if (!$header) {
            return service('response')->setStatusCode(401)->setJSON(['error' => true, 'message' => 'Authorization header missing']);
        }

        $token = null;
        if (preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            return service('response')->setStatusCode(401)->setJSON(['error' => true, 'message' => 'Token not provided']);
        }

        try {
            $secret = getenv('JWT_SECRET');
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            // Attach user info to request for controller use
            $request->user = $decoded;

        } catch (\Exception $e) {
            return service('response')->setStatusCode(401)->setJSON(['error' => true, 'message' => 'Invalid or expired token']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post processing
    }
}
