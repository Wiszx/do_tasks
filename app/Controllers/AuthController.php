<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use CodeIgniter\HTTP\IncomingRequest;

/**
 * @property IncomingRequest $request
 */

class AuthController extends ResourceController
{
    protected $modelName = 'App\Models\UserModel';
    protected $format = 'json';

    // POST /api/auth/register - Registrasi user
    public function register()
    {
        $json = $this->request->getJSON(true);

        $rules = [
            'nama'                 => 'required|max_length[100]',
            'email'                => 'required|valid_email|is_unique[users.email]',
            'password'             => 'required|min_length[6]',
            'konfirmasi_password'  => 'required|matches[password]'
        ];

        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi',
                'max_length' => 'Nama maksimal 100 karakter'
            ],
            'email' => [
                'required'    => 'Email wajib diisi',
                'valid_email' => 'Format email tidak valid',
                'is_unique'   => 'Email sudah digunakan'
            ],
            'password' => [
                'required'   => 'Password wajib diisi',
                'min_length' => 'Password minimal 6 karakter'
            ],
            'konfirmasi_password' => [
                'required' => 'Konfirmasi password wajib diisi',
                'matches'  => 'Konfirmasi password tidak sama'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'nama'     => $json['nama'],
            'email'    => $json['email'],
            'password' => $json['password'],
            'is_login' => 0
        ];

        if ($this->model->insert($data)) {
            $user = $this->model->find($this->model->insertID());
            unset($user['password']);

            return $this->respondCreated([
                'status'   => 201,
                'error'    => null,
                'messages' => 'Registrasi berhasil. Silahkan login',
                'data'     => $user
            ]);
        } else {
            return $this->fail($this->model->errors());
        }
    }

    // POST /api/auth/login - Login user
    public function login()
    {
        $json = $this->request->getJSON(true);

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        $messages = [
            'email' => [
                'required'    => 'Email wajib diisi',
                'valid_email' => 'Format email tidak valid'
            ],
            'password' => [
                'required' => 'Password wajib diisi'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->fail($this->validator->getErrors());
        }

        $user = $this->model->where('email', $json['email'])->first();

        if (!$user) {
            return $this->failNotFound('Email tidak ditemukan');
        }

        if (!password_verify($json['password'], $user['password'])) {
            return $this->failUnauthorized('Password salah');
        }

        // Set is_login = 1
        $this->model->update($user['id_user'], ['is_login' => 1]);

        // Refresh user data
        $user = $this->model->find($user['id_user']);
        unset($user['password']);

        $key = getenv('JWT_SECRET') ?: 'your_secret_key_here_change_this';
        $payload = [
            'iat' => time(),
            'exp' => time() + (60 * 60), // 1 jam
            'uid' => $user['id_user'],
            'email' => $user['email']
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'messages' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'user'  => $user
            ]
        ]);
    }

    // POST /api/auth/logout - Logout user
    public function logout()
    {
        helper('auth');
        $userId = get_user_id();

        if (!$userId) {
            return $this->failUnauthorized('Harus login dulu');
        }

        // Validasi is_login
        $user = $this->model->find($userId);
        if (!$user || $user['is_login'] != 1) {
            return $this->failUnauthorized('Session tidak valid. Silahkan login ulang');
        }

        // Set is_login = 0
        $this->model->update($userId, ['is_login' => 0]);

        // Blacklist token (optional)
        $request = service('request');
        $authHeader = $request->getHeaderLine('Authorization');
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $blacklistModel = new \App\Models\BlacklistModel();
            $blacklistModel->insert([
                'token' => $matches[1],
                'expired_at' => date('Y-m-d H:i:s', time() + 3600)
            ]);
        }

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'messages' => 'Logout berhasil'
        ]);
    }

    // GET /api/auth/me - Data user yang sedang login
    public function me()
    {
        helper('auth');
        $userId = get_user_id();

        if (!$userId) {
            return $this->failUnauthorized('Token tidak valid. Harus login dulu');
        }

        $user = $this->model->find($userId);

        if (!$user) {
            return $this->failNotFound('User tidak ditemukan');
        }

        // Validasi is_login
        if ($user['is_login'] != 1) {
            $this->model->update($userId, ['is_login' => 0]);
            return $this->failUnauthorized('Session expired. Harus login ulang');
        }

        unset($user['password']);

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'data'   => $user
        ]);
    }

    // PUT /api/auth/update - Update profile
    public function updateProfile()
    {
        helper('auth');
        $userId = get_user_id();

        if (!$userId) {
            return $this->failUnauthorized('Token tidak valid. Harus login dulu');
        }

        $json = $this->request->getJSON(true);
        $user = $this->model->find($userId);

        if (!$user) {
            return $this->failNotFound('User tidak ditemukan');
        }

        // Validasi is_login
        if ($user['is_login'] != 1) {
            return $this->failUnauthorized('Session expired. Harus login ulang');
        }

        $rules = [
            'nama'  => 'permit_empty|min_length[3]|max_length[100]',
            'email' => 'permit_empty|valid_email|is_unique[users.email,id_user,' . $userId . ']'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [];
        $needsLogout = false;

        // Update nama
        if (isset($json['nama']) && !empty($json['nama'])) {
            $data['nama'] = $json['nama'];
        }

        // Update email → logout
        if (isset($json['email']) && !empty($json['email'])) {
            $data['email'] = $json['email'];
            $needsLogout = true;
        }

        // Update password → perlu password lama + logout
        if (isset($json['password']) && !empty($json['password'])) {
            $passRules = [
                'password_lama'         => 'required|min_length[6]',
                'password'              => 'required|min_length[6]|max_length[255]',
                'konfirmasi_password'   => 'required|matches[password]'
            ];

            $passMessages = [
                'password_lama' => [
                    'required'   => 'Password lama wajib diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ],
                'password' => [
                    'required'   => 'Password baru wajib diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ],
                'konfirmasi_password' => [
                    'required' => 'Konfirmasi password wajib diisi',
                    'matches'  => 'Konfirmasi password tidak sama'
                ]
            ];

            if (!$this->validate($passRules, $passMessages)) {
                return $this->fail($this->validator->getErrors());
            }

            // Verifikasi password lama
            if (!password_verify($json['password_lama'], $user['password'])) {
                return $this->fail('Password lama salah');
            }

            $data['password'] = password_hash($json['password'], PASSWORD_DEFAULT);
            $needsLogout = true;
        }

        if (empty($data)) {
            return $this->fail('Tidak ada data yang diubah');
        }

        // Jika logout diperlukan, set is_login=0
        if ($needsLogout) {
            $data['is_login'] = 0;
        }

        // 🔥 SKIP CALLBACK (password sudah di-hash manual)
        $this->model->skipValidation(false);
        if (isset($data['password'])) {
            $this->model->allowCallbacks(false);  // Skip hashPassword callback
        }

        if ($this->model->update($userId, $data)) {
            // Reset callback
            $this->model->allowCallbacks(true);

            $updatedUser = $this->model->find($userId);
            unset($updatedUser['password']);

            $response = [
                'status'    => 200,
                'error'     => null,
                'messages'  => 'Data user berhasil diupdate',
                'data'      => $updatedUser,
                'logout'    => $needsLogout
            ];

            if ($needsLogout) {
                $response['messages'] .= '. Silahkan login ulang untuk keamanan';
            }

            return $this->respond($response);
        }

        $this->model->allowCallbacks(true);
        return $this->fail('Gagal update data user');
    }

    // DELETE /api/auth/me - Hapus akun
    public function deleteAccount()
    {
        helper('auth');
        $userId = get_user_id();

        if (!$userId) {
            return $this->failUnauthorized('Token tidak valid. Harus login dulu');
        }

        $json = $this->request->getJSON(true);

        $rules = [
            'password' => 'required|min_length[6]'
        ];

        $messages = [
            'password' => [
                'required'   => 'Password wajib diisi untuk konfirmasi',
                'min_length' => 'Password minimal 6 karakter'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->fail($this->validator->getErrors());
        }

        $user = $this->model->find($userId);

        if (!$user) {
            return $this->failNotFound('User tidak ditemukan');
        }

        // Validasi is_login
        if ($user['is_login'] != 1) {
            return $this->failUnauthorized('Session expired. Harus login ulang');
        }

        // Verifikasi password
        if (!password_verify($json['password'], $user['password'])) {
            return $this->failUnauthorized('Password salah');
        }

        // Blacklist token sebelum delete
        $request = service('request');
        $authHeader = $request->getHeaderLine('Authorization');
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $blacklistModel = new \App\Models\BlacklistModel();
            $blacklistModel->insert([
                'token' => $matches[1],
                'expired_at' => date('Y-m-d H:i:s', time() + 3600)
            ]);
        }

        if ($this->model->delete($userId)) {
            return $this->respondDeleted([
                'status' => 200,
                'error'  => null,
                'messages' => 'Akun berhasil dihapus permanen'
            ]);
        }

        return $this->fail('Gagal hapus akun');
    }

    // Helper decode token
    private function decodeToken(string $token): array
    {
        $key = getenv('JWT_SECRET') ?: 'your_secret_key_change_this';

        try {
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            return (array) $decoded;
        } catch (\Exception $e) {
            log_message('error', 'JWT decode error: ' . $e->getMessage());
            return [];
        }
    }
}
