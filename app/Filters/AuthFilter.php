<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\IncomingRequest;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

#[\AllowDynamicProperties]
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');
        /** @var IncomingRequest $request */
        $header = $request->getHeader('Authorization');
        
        if (!$header) {
            return service('response')->setJSON([
                'status' => 401,
                'error'  => true,
                'messages' => 'Token tidak ditemukan'
            ])->setStatusCode(401);
        }

        $token = null;
        
        // Extract token from "Bearer <token>"
        if (preg_match('/Bearer\s(\S+)/', $header->getValue(), $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            return service('response')->setJSON([
                'status' => 401,
                'error'  => true,
                'messages' => 'Format token tidak valid'
            ])->setStatusCode(401);
        }

        try {
            $key = getenv('JWT_SECRET') ?: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3MzYwMDQwMDAsImV4cCI6MTczNjAwNzYwMCwidWlkIjoxLCJlbWFpbCI6ImpvaG5AZXhhbXBsZS5jb20ifQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c';
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            
            // Add user id to request
            set_user_id($decoded->uid);
            
        } catch (Exception $e) {
            return service('response')->setJSON([
                'status' => 401,
                'error'  => true,
                'messages' => 'Token tidak valid: ' . $e->getMessage()
            ])->setStatusCode(401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
