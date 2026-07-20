<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\CompteModel;
use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    /**
     * Affiche le solde du compte connecté.
     */
    public function solde()
    {
        $compteModel = new CompteModel();
        $compte      = $compteModel->find(session()->get('compte_id'));

        return view('client/solde', ['compte' => $compte]);
    }

    /**
     * Affiche l'historique des opérations du compte connecté.
     */
    public function historique()
    {
        $transactionModel = new TransactionModel();
        $compteId         = session()->get('compte_id');

        $historique = $transactionModel->historiqueCompte($compteId);

        return view('client/historique', [
            'historique' => $historique,
            'compteId'   => $compteId,
        ]);
    }
}