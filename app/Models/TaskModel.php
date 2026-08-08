<?php
namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id_task';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_user', 'task', 'waktu', 'tanggal', 
        'keterangan', 'status', 'prioritas'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'id_user'   => 'required|numeric',
        'task'      => 'required|max_length[255]',
        'status'    => 'in_list[0,1,2]',
        'prioritas' => 'in_list[0,1]'
    ];
    
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
