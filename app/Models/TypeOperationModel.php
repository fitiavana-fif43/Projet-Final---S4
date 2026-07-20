<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeOperationModel extends Model
{
    protected $table         = 'types_operation';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['code', 'libelle', 'actif'];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    public function findByCode(string $code): ?array
    {
        return $this->where('code', $code)->first();
    }
}