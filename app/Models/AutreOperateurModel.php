<?php

namespace App\Models;

use CodeIgniter\Model;

class AutreOperateurModel extends Model
{
    protected $table         = 'autres_operateurs';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nom', 'prefixe', 'commission_pourcentage', 'actif', 'montant_regle'];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    /**
     * Retrouve l'autre opérateur actif correspondant au préfixe d'un numéro,
     * ou null si ce numéro ne correspond à aucun opérateur externe configuré.
     */
    public function trouverParNumero(string $numero): ?array
    {
        $prefixe = substr($numero, 0, 3);

        return $this->where('prefixe', $prefixe)
                    ->where('actif', 1)
                    ->first();
    }

    /** Situation des montants (principal) à envoyer à chaque opérateur */
    public function situationMontantsAEnvoyer(): array
    {
        return $this->db->table('vw_montants_a_envoyer')->orderBy('nom', 'ASC')->get()->getResultArray();
    }

    /** Marque le solde actuellement dû comme réglé (remise à zéro du restant) */
    public function marquerRegle(int $id): void
    {
        $situation = $this->db->table('vw_montants_a_envoyer')->where('autre_operateur_id', $id)->get()->getRowArray();

        if ($situation !== null) {
            $this->update($id, ['montant_regle' => $situation['total_envoye']]);
        }
    }
}