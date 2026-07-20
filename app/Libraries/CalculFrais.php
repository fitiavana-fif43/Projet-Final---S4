<?php

namespace App\Libraries;

use App\Models\BaremeFraisModel;
use RuntimeException;

/**
 * Centralise le calcul des frais pour toutes les opérations
 * (dépôt, retrait, transfert), en fonction du barème configuré
 * par l'opérateur.
 */
class CalculFrais
{
    protected BaremeFraisModel $baremeModel;

    public function __construct()
    {
        $this->baremeModel = new BaremeFraisModel();
    }

    /**
     * Calcule le montant des frais pour un type d'opération et un montant donnés.
     *
     * @throws RuntimeException si aucune tranche de barème ne correspond au montant
     */
    public function calculer(int $typeOperationId, float $montant): float
    {
        $tranche = $this->baremeModel->trancheApplicable($typeOperationId, $montant);

        if ($tranche === null) {
            throw new RuntimeException("Aucun barème de frais configuré pour ce montant.");
        }

        if ($tranche['frais_type'] === 'fixe') {
            return (float) $tranche['valeur_frais'];
        }

        // pourcentage : valeur_frais est exprimée en % (ex: 1.5 => 1.5%)
        return round($montant * ((float) $tranche['valeur_frais'] / 100), 2);
    }

    /**
     * Calcule la commission additionnelle (V2) prélevée pour un transfert
     * sortant vers un autre opérateur, à partir de son % configuré.
     */
    public function calculerCommissionExterne(float $montant, float $commissionPourcentage): float
    {
        return round($montant * ($commissionPourcentage / 100), 2);
    }
}