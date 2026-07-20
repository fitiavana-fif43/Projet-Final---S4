<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'compte_id', 'compte_destination_id', 'autre_operateur_id', 'type_operation_id',
        'montant', 'frais', 'commission_externe', 'solde_apres', 'statut',
    ];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    public function historiqueCompte(int $compteId): array
    {
        return $this->select('transactions.*, types_operation.libelle as type_libelle, types_operation.code as type_code, autres_operateurs.nom as autre_operateur_nom')
                    ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
                    ->join('autres_operateurs', 'autres_operateurs.id = transactions.autre_operateur_id', 'left')
                    ->where('transactions.compte_id', $compteId)
                    ->orWhere('transactions.compte_destination_id', $compteId)
                    ->orderBy('transactions.date_transaction', 'DESC')
                    ->findAll();
    }

    /** Gains "internes" de l'opérateur (hors transferts externes), groupés par type d'opération */
    public function gainsOperateurParType(): array
    {
        return $this->db->table('vw_gains_operateur_par_type')->get()->getResultArray();
    }

    /** Gains liés aux transferts sortants vers les autres opérateurs (frais + commission) */
    public function gainsExterneParOperateur(): array
    {
        return $this->db->table('vw_gains_externe_par_operateur')->get()->getResultArray();
    }

    public function gainTotal(): array
    {
        return $this->db->table('vw_gains_total')->get()->getRowArray();
    }
}