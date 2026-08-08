<?php

namespace App\Models;

use CodeIgniter\Model;

class BlacklistModel extends Model
{
      protected $table          = 'blacklist_tokens';
      protected $primaryKey     = 'id';
      protected $useAutoIncrement = true;
      protected $returnType     = 'array';
      protected $useSoftDeletes = false;
      protected $protectFields  = true;
      protected $allowedFields  = ['token', 'expired_at'];

      // Skip validation & callbacks
      protected $skipValidation = true;
      protected $useTimestamps  = false;

      public function isBlacklisted($token)
      {
            // Auto hapus expired tokens
            $this->where('expired_at <', date('Y-m-d H:i:s'))->delete();

            return $this->where('token', $token)
                  ->where('expired_at >', date('Y-m-d H:i:s'))
                  ->first() !== null;
      }
}
