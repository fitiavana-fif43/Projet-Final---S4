<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Libraries\CalculFrais;
use App\Models\CompteModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;

class OperationController extends BaseController
{
    protected CompteModel $compteModel;
    protected TransactionModel $transactionModel;
    protected TypeOperationModel $typeModel;
    protected CalculFrais $calculFrais;

    public function __construct()
    {
        $this->compteModel      = new CompteModel();
        $this->transactionModel = new TransactionModel();
        $this->typeModel        = new TypeOperationModel();
        $this->calculFrais      = new CalculFrais();
    }

    // -----------------------------------------------------------------
    // DEPOT
    // -----------------------------------------------------------------
    public function depot()
    {
        return view('client/depot', ['erreur' => session()->getFlashdata('erreur')]);
    }

    public function depotValider()
    {
        $montant = (float) $this->request->getPost('montant');

        if ($montant <= 0) {
            return redirect()->to('/client/depot')->with('erreur', 'Montant invalide.');
        }

        $compteId = session()->get('compte_id');
        $type     = $this->typeModel->findByCode('depot');

        try {
            $frais = $this->calculFrais->calculer($type['id'], $montant);
        } catch (\RuntimeException $e) {
            return redirect()->to('/client/depot')->with('erreur', $e->getMessage());
        }

        $db = db_connect();
        $db->transStart();

        $this->compteModel->crediter($compteId, $montant);
        $compte = $this->compteModel->find($compteId);

        $this->transactionModel->insert([
            'compte_id'         => $compteId,
            'type_operation_id' => $type['id'],
            'montant'           => $montant,
            'frais'             => $frais,
            'solde_apres'       => $compte['solde'],
        ]);

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Dépôt de ' . $montant . ' Ar effectué.');
    }

    // -----------------------------------------------------------------
    // RETRAIT
    // -----------------------------------------------------------------
    public function retrait()
    {
        return view('client/retrait', ['erreur' => session()->getFlashdata('erreur')]);
    }

    public function retraitValider()
    {
        $montant  = (float) $this->request->getPost('montant');
        $compteId = session()->get('compte_id');
        $compte   = $this->compteModel->find($compteId);

        if ($montant <= 0) {
            return redirect()->to('/client/retrait')->with('erreur', 'Montant invalide.');
        }

        $type = $this->typeModel->findByCode('retrait');

        try {
            $frais = $this->calculFrais->calculer($type['id'], $montant);
        } catch (\RuntimeException $e) {
            return redirect()->to('/client/retrait')->with('erreur', $e->getMessage());
        }

        $total = $montant + $frais;

        if ($compte['solde'] < $total) {
            return redirect()->to('/client/retrait')->with('erreur', 'Solde insuffisant (montant + frais = ' . $total . ' Ar).');
        }

        $db = db_connect();
        $db->transStart();

        $this->compteModel->debiter($compteId, $total);
        $compteApres = $this->compteModel->find($compteId);

        $this->transactionModel->insert([
            'compte_id'         => $compteId,
            'type_operation_id' => $type['id'],
            'montant'           => $montant,
            'frais'             => $frais,
            'solde_apres'       => $compteApres['solde'],
        ]);

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Retrait de ' . $montant . ' Ar effectué (frais : ' . $frais . ' Ar).');
    }

    // -----------------------------------------------------------------
    // TRANSFERT
    // -----------------------------------------------------------------
    public function transfert()
    {
        return view('client/transfert', ['erreur' => session()->getFlashdata('erreur')]);
    }

    public function transfertValider()
    {
        $montant        = (float) $this->request->getPost('montant');
        $numeroDest     = trim((string) $this->request->getPost('numero_destinataire'));
        $compteId       = session()->get('compte_id');
        $compte         = $this->compteModel->find($compteId);
        $numeroSource   = $compte['numero_telephone'];

        if ($montant <= 0) {
            return redirect()->to('/client/transfert')->with('erreur', 'Montant invalide.');
        }

        if (! preg_match('/^0[0-9]{9}$/', $numeroDest)) {
            return redirect()->to('/client/transfert')->with('erreur', 'Numéro du destinataire invalide.');
        }

        if ($numeroDest === $numeroSource) {
            return redirect()->to('/client/transfert')->with('erreur', 'Vous ne pouvez pas transférer vers votre propre numéro.');
        }

        $destinataire = $this->compteModel->findByNumero($numeroDest);

        if ($destinataire === null) {
            return redirect()->to('/client/transfert')->with('erreur', 'Ce numéro n\'a pas de compte chez cet opérateur.');
        }

        $type = $this->typeModel->findByCode('transfert');

        try {
            $frais = $this->calculFrais->calculer($type['id'], $montant);
        } catch (\RuntimeException $e) {
            return redirect()->to('/client/transfert')->with('erreur', $e->getMessage());
        }

        $total = $montant + $frais;

        if ($compte['solde'] < $total) {
            return redirect()->to('/client/transfert')->with('erreur', 'Solde insuffisant (montant + frais = ' . $total . ' Ar).');
        }

        $db = db_connect();
        $db->transStart();

        $this->compteModel->debiter($compteId, $total);
        $this->compteModel->crediter($destinataire['id'], $montant);
        $compteApres = $this->compteModel->find($compteId);

        $this->transactionModel->insert([
            'compte_id'             => $compteId,
            'compte_destination_id' => $destinataire['id'],
            'type_operation_id'     => $type['id'],
            'montant'               => $montant,
            'frais'                 => $frais,
            'solde_apres'           => $compteApres['solde'],
        ]);

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Transfert de ' . $montant . ' Ar vers ' . $numeroDest . ' effectué.');
    }
}
