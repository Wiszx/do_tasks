<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;

class ProfileController extends ResourceController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    public function update()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);
        
        // Ambil user dari token (sesuaikan JWT)
        $user = $this->getUserFromToken($token);
        if (!$user) {
            return $this->failUnauthorized('Invalid token');
        }
        
        $data = $this->request->getJSON(true);
        
        $rules = [
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email'
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors(), 400);
        }
        
        $updateData = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        if ($this->userModel->update($user['id_user'], $updateData)) {
            return $this->respond([
                'status' => true,
                'message' => 'Profile updated successfully'
            ]);
        }
        
        return $this->fail('Failed to update profile');
    }
    
    public function delete()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);
        $user = $this->getUserFromToken($token);
        
        if (!$user) {
            return $this->failUnauthorized();
        }
        
        $data = $this->request->getJSON(true);
        $dbUser = $this->userModel->find($user['id_user']);
        
        if (!password_verify($data['password'], $dbUser['password'])) {
            return $this->fail('Wrong password', 400);
        }
        
        if ($this->userModel->delete($user['id_user'])) {
            return $this->respond(['status' => true, 'message' => 'Account deleted']);
        }
        
        return $this->fail('Failed to delete account');
    }
    
    private function getUserFromToken($token)
    {
        // TODO: Implement JWT decode
        // Temporary: ambil dari localStorage atau session
        $userStr = $_COOKIE['user'] ?? null; // Atau dari session
        return $userStr ? json_decode($userStr, true) : null;
    }
}
