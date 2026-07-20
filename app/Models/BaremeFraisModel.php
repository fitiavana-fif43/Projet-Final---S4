<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeFraisModel extends Model
{
    protected $table         = 'baremes_frais';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['type_operation_id', 'montant_min', 'montant_max', 'frais_type', 'valeur_frais'];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    public function getByTypeOperation(int $typeOperationId): array
    {
        return $this->where('type_operation_id', $typeOperationId)
                    ->orderBy('montant_min', 'ASC')
                    ->findAll();
    }

    /**
     * Trouve la tranche de frais applicable à un montant pour un type d'opération donné.
     */
    public function trancheApplicable(int $typeOperationId, float $montant): ?array
    {
        return $this->where('type_operation_id', $typeOperationId)
                    ->where('montant_min <=', $montant)
                    ->where('montant_max >=', $montant)
                    ->first();
    }
}