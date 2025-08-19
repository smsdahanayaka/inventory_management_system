<?php

namespace App\Modules\Auth\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Modules\Auth\Models\UserModel;
use Firebase\JWT\JWT;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function register()
    {
        try {
            $data = $this->request->getJSON();

            $validation = \Config\Services::validation();
            $validation->setRules([
                'name'     => 'required',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]',
                'phone'    => 'required',
            ]);

            if (!$validation->run((array)$data)) {
                return $this->failValidationErrors($validation->getErrors());
            }

            $userModel = new UserModel();

            $userData = [
                'name'     => $data->name,
                'email'    => $data->email,
                'password' => password_hash($data->password, PASSWORD_DEFAULT),
                'phone'    => $data->phone,
                'role'     => 'customer',
            ];

            $userModel->insert($userData);

            return $this->respondCreated(['message' => 'User created. Please verify email if applicable.']);
        } catch (\Exception $e) {
            return $this->failServerError('Server error: ' . $e->getMessage());
        }
    }

    public function login()
    {
        $data = $this->request->getJSON();

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ]);

        if (!$validation->run((array)$data)) {
            return $this->failValidationErrors($validation->getErrors());
        }

        $userModel = new UserModel();

        // Find user by email
        $user = $userModel->where('email', $data->email)->first();

        if (!$user) {
            return $this->failNotFound('User not found');
        }

        // Verify password
        if (!password_verify($data->password, $user['password'])) {
            return $this->failUnauthorized('Invalid credentials');
        }

        // Prepare JWT payload
        $key = getenv('JWT_SECRET');
        $payload = [
            'iat'  => time(),
            'exp'  => time() + 3600,  // Token expires in 1 hour
            'uid'  => $user['id'],
            'role' => $user['role'],
            'email' => $user['email'],
        ];

        // Generate JWT token
        $jwt = \Firebase\JWT\JWT::encode($payload, $key, 'HS256');

        // Return success response with token and user info
        return $this->respond([
            'status' => 200,
            'message' => 'Login successful',
            'token' => $jwt,
            'user' => [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'role'  => $user['role'],
            ],
        ]);
    }


    // Implement me, logout etc.
}
