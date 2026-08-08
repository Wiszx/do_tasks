<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\IncomingRequest;

/**
 * @property IncomingRequest $request
 */
class TaskController extends ResourceController
{
    protected $modelName = 'App\Models\TaskModel';
    protected $format = 'json';

    // Validasi is_login helper
    private function validateLogin($userId)
    {
        if (!$userId) {
            return $this->failUnauthorized('Token tidak valid. Harus login dulu');
        }

        $userModel = model(UserModel::class);
        $user = $userModel->select('is_login')->find($userId);

        if (!$user) {
            return $this->failNotFound('User tidak ditemukan');
        }

        if ($user['is_login'] != 1) {
            return $this->failUnauthorized('Session expired. Harus login ulang');
        }

        return null; // Valid
    }

    // POST /api/tasks - Membuat task baru
    public function create()
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $json = $this->request->getJSON(true);

        $rules = [
            'task'       => 'required|max_length[255]',
            'waktu'      => 'permit_empty|regex_match[/^([01]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/]', // Format HH:MM:SS
            'tanggal'    => 'permit_empty|valid_date',
            'keterangan' => 'permit_empty',
            'status'     => 'permit_empty|in_list[0,1,2]',
            'prioritas'  => 'permit_empty|in_list[0,1]'
        ];

        $messages = [
            'task' => [
                'required'   => 'Task wajib diisi',
                'max_length' => 'Task maksimal 255 karakter'
            ],
            'waktu' => [
                'regex_match' => 'Format waktu harus HH:MM:SS (contoh: 10:00:00)'
            ],
            'tanggal' => [
                'valid_date' => 'Format tanggal tidak valid'
            ],
            'status' => [
                'in_list' => 'Status harus 0 (Pending), 1 (In Progress), atau 2 (Done)'
            ],
            'prioritas' => [
                'in_list' => 'Prioritas harus 0 (Normal) atau 1 (Penting)'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'id_user'    => $userId,
            'task'       => $json['task'],
            'waktu'      => $json['waktu'] ?? null,
            'tanggal'    => $json['tanggal'] ?? null,
            'keterangan' => $json['keterangan'] ?? null,
            'status'     => $json['status'] ?? 0,
            'prioritas'  => $json['prioritas'] ?? 0
        ];

        if ($this->model->insert($data)) {
            $newTask = $this->model->find($this->model->insertID());

            return $this->respondCreated([
                'status'   => 201,
                'error'    => null,
                'messages' => 'Task berhasil dibuat',
                'data'     => $newTask
            ]);
        } else {
            return $this->fail($this->model->errors());
        }
    }

    // GET /api/tasks - Mengambil semua task user (dengan filter optional)
    // GET /api/tasks?status=0 - Filter pending
    // GET /api/tasks?status=1 - Filter in progress
    // GET /api/tasks?status=2 - Filter done
    // GET /api/tasks?prioritas=1 - Filter prioritas penting
    // GET /api/tasks?status=1&prioritas=1 - Kombinasi filter
    public function index()
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        // Query builder
        $builder = $this->model->where('id_user', $userId);

        // Filter berdasarkan status (query parameter)
        $status = $this->request->getGet('status');
        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $builder->where('status', $status);
        }

        // Filter berdasarkan prioritas (bonus)
        $prioritas = $this->request->getGet('prioritas');
        if ($prioritas !== null && in_array($prioritas, ['0', '1'])) {
            $builder->where('prioritas', $prioritas);
        }

        // Filter berdasarkan tanggal (bonus)
        $tanggal = $this->request->getGet('tanggal');
        if ($tanggal !== null) {
            $builder->where('tanggal', $tanggal);
        }

        $tasks = $builder->orderBy('created_at', 'DESC')->findAll();

        // Info untuk response
        $filterInfo = [];
        if ($status !== null) {
            $statusLabel = ['0' => 'Pending', '1' => 'In Progress', '2' => 'Done'];
            $filterInfo['status'] = $statusLabel[$status];
        }
        if ($prioritas !== null) {
            $filterInfo['prioritas'] = $prioritas == 1 ? 'Penting' : 'Normal';
        }

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'data'   => $tasks,
            'total'  => count($tasks),
            'filter' => $filterInfo
        ]);
    }

    // GET /api/tasks/pending - Shortcut untuk pending tasks
    public function pending()
    {
        $this->request->setGlobal('get', ['status' => '0']);
        return $this->index();
    }

    // GET /api/tasks/progress - Shortcut untuk in progress tasks
    public function progress()
    {
        $this->request->setGlobal('get', ['status' => '1']);
        return $this->index();
    }

    // GET /api/tasks/done - Shortcut untuk done tasks
    public function done()
    {
        $this->request->setGlobal('get', ['status' => '2']);
        return $this->index();
    }

        public function prioritas()
    {
        $this->request->setGlobal('get', ['prioritas' => '1']);
        return $this->index();
    }

        public function nonprioritas()
    {
        $this->request->setGlobal('get', ['prioritas' => '0']);
        return $this->index();
    }


    // GET /api/tasks/{id} - Detail 1 task
    public function show($id = null)
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $task = $this->model->where('id_task', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$task) {
            return $this->failNotFound('Task tidak ditemukan atau bukan milik Anda');
        }

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'data'   => $task
        ]);
    }

    // PUT /api/tasks/{id} - Edit task
    public function update($id = null)
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $json = $this->request->getJSON(true);

        $task = $this->model->where('id_task', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$task) {
            return $this->failNotFound('Task tidak ditemukan atau bukan milik Anda');
        }

        $rules = [
            'task'       => 'permit_empty|max_length[255]',
            'waktu'      => 'permit_empty|regex_match[/^([01]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/]',
            'tanggal'    => 'permit_empty|valid_date',
            'keterangan' => 'permit_empty',
            'status'     => 'permit_empty|in_list[0,1,2]',
            'prioritas'  => 'permit_empty|in_list[0,1]'
        ];

        $messages = [
            'task' => [
                'max_length' => 'Task maksimal 255 karakter'
            ],
            'waktu' => [
                'regex_match' => 'Format waktu harus HH:MM:SS (contoh: 10:00:00)'
            ],
            'tanggal' => [
                'valid_date' => 'Format tanggal tidak valid'
            ],
            'status' => [
                'in_list' => 'Status harus 0 (Pending), 1 (In Progress), atau 2 (Done)'
            ],
            'prioritas' => [
                'in_list' => 'Prioritas harus 0 (Normal) atau 1 (Penting)'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [];

        if (isset($json['task'])) $data['task'] = $json['task'];
        if (isset($json['waktu'])) $data['waktu'] = $json['waktu'];
        if (isset($json['tanggal'])) $data['tanggal'] = $json['tanggal'];
        if (isset($json['keterangan'])) $data['keterangan'] = $json['keterangan'];
        if (isset($json['status'])) $data['status'] = $json['status'];
        if (isset($json['prioritas'])) $data['prioritas'] = $json['prioritas'];

        if (empty($data)) {
            return $this->fail('Tidak ada data yang diubah');
        }

        if ($this->model->update($id, $data)) {
            $updatedTask = $this->model->find($id);

            return $this->respond([
                'status'   => 200,
                'error'    => null,
                'messages' => 'Task berhasil diupdate',
                'data'     => $updatedTask
            ]);
        } else {
            return $this->fail('Gagal update task');
        }
    }

    // DELETE /api/tasks/{id} - Hapus task (status Pending saja)
    public function delete($id = null)
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $task = $this->model->where('id_task', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$task) {
            return $this->failNotFound('Task tidak ditemukan atau bukan milik Anda');
        }

        // Cek status, hanya pending yang bisa dihapus
        if ($task['status'] != 0) {
            return $this->fail('Hanya task dengan status Pending yang bisa dihapus');
        }

        if ($this->model->delete($id)) {
            return $this->respondDeleted([
                'status'   => 200,
                'error'    => null,
                'messages' => 'Task berhasil dihapus'
            ]);
        } else {
            return $this->fail('Gagal menghapus task');
        }
    }

    // PUT /api/tasks/{id}/start - Pending → In Progress
    public function start($id = null)
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $task = $this->model->where('id_task', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$task) {
            return $this->failNotFound('Task tidak ditemukan atau bukan milik Anda');
        }

        if ($task['status'] != 0) {
            return $this->fail('Task harus berstatus Pending untuk dimulai');
        }

        if ($this->model->update($id, ['status' => 1])) {
            $updatedTask = $this->model->find($id);

            return $this->respond([
                'status'   => 200,
                'error'    => null,
                'messages' => 'Task berhasil dimulai (In Progress)',
                'data'     => $updatedTask
            ]);
        } else {
            return $this->fail('Gagal memulai task');
        }
    }

    // PUT /api/tasks/{id}/complete - In Progress → Done
    public function complete($id = null)
    {
        helper('auth');
        $userId = get_user_id();

        // Validasi is_login
        $loginCheck = $this->validateLogin($userId);
        if ($loginCheck !== null) {
            return $loginCheck;
        }

        $task = $this->model->where('id_task', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$task) {
            return $this->failNotFound('Task tidak ditemukan atau bukan milik Anda');
        }

        if ($task['status'] != 1) {
            return $this->fail('Task harus berstatus In Progress untuk diselesaikan');
        }

        if ($this->model->update($id, ['status' => 2])) {
            $updatedTask = $this->model->find($id);

            return $this->respond([
                'status'   => 200,
                'error'    => null,
                'messages' => 'Task berhasil diselesaikan (Done)',
                'data'     => $updatedTask
            ]);
        } else {
            return $this->fail('Gagal menyelesaikan task');
        }
    }
}
