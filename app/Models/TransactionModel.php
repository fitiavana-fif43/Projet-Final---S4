<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'compte_id', 'compte_destination_id', 'type_operation_id',
        'montant', 'frais', 'solde_apres', 'statut',
    ];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    public function historiqueCompte(int $compteId): array
    {
        return $this->select('transactions.*, types_operation.libelle as type_libelle, types_operation.code as type_code')
                    ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
                    ->where('transactions.compte_id', $compteId)
                    ->orWhere('transactions.compte_destination_id', $compteId)
                    ->orderBy('transactions.date_transaction', 'DESC')
                    ->findAll();
    }

    /** Gains de l'opérateur, groupés par type d'opération */
    public function gainsParType(): array
    {
        return $this->db->table('vw_gains_par_type')->get()->getResultArray();
    }

    public function gainTotal(): array
    {
        return $this->db->table('vw_gains_total')->get()->getRowArray();
    }
}