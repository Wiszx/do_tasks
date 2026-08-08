<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nama', 'email', 'password', 'is_login'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama'     => 'required|max_length[100]',
        'email'    => 'required|valid_email|is_unique[users.email,id_user,{id_user}]',
        'password' => 'required|min_length[6]'
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama wajib diisi',
            'max_length' => 'Nama maksimal 100 karakter'
        ],
        'email' => [
            'required'     => 'Email wajib diisi',
            'valid_email'  => 'Email tidak valid',
            'is_unique'    => 'Email sudah digunakan'
        ],
        'password' => [
            'required'   => 'Password wajib diisi',
            'min_length' => 'Password minimal 6 karakter'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword', 'blacklistToken'];

    public function hashPassword(array $data)
    {
        $password = $data['data']['password'] ?? $data['password'] ?? null;

        if ($password) {
            // Skip jika sudah di-hash (cek format bcrypt)
            if (!preg_match('/^\$2[ayb]\$.{56}$/', $password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                if (isset($data['data'])) {
                    $data['data']['password'] = $hashedPassword;
                } else {
                    $data['password'] = $hashedPassword;
                }
            }
        }

        return $data;
    }


    public function blacklistToken(array $data)
    {
        $request = \Config\Services::request();
        $authHeader = $request->getHeaderLine('Authorization');

        // Cek apakah ada perubahan sensitif
        if (isset($data['email']) || isset($data['password'])) {
            if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                $token = $matches[1];
                $blacklistModel = new \App\Models\BlacklistModel();
                $blacklistModel->insert([
                    'token' => $token,
                    'expired_at' => date('Y-m-d H:i:s', time() + 3600) // 1 jam blacklist
                ]);
            }
        }

        return $data;
    }
}
