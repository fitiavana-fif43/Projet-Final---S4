<?php

namespace App\Models;

use CodeIgniter\Model;

class SettlementModel extends Model
{
    protected $table         = 'vw_montants_a_envoyer';
    protected $primaryKey    = 'autre_operateur_id';
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    /**
     * Récupère la situation de tous les montants à envoyer aux autres opérateurs.
     */
    public function findAllSettlements(): array
    {
        return $this->orderBy('nom', 'ASC')->findAll();
    }

    /**
     * Marque le montant restant comme réglé pour un opérateur donné.
     */
    public function marquerRegle(int $autreOperateurId): bool
    {
        $situation = $this->db->table('vw_montants_a_envoyer')
            ->where('autre_operateur_id', $autreOperateurId)
            ->get()
            ->getRowArray();

        if ($situation === null) {
            return false;
        }

        return $this->update($autreOperateurId, ['montant_regle' => $situation['total_envoye']]);
    }
}
