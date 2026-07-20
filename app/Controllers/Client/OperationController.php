<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Libraries\CalculFrais;
use App\Models\AutreOperateurModel;
use App\Models\CompteModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;

class OperationController extends BaseController
{
    protected CompteModel $compteModel;
    protected TransactionModel $transactionModel;
    protected TypeOperationModel $typeModel;
    protected AutreOperateurModel $autreOperateurModel;
    protected CalculFrais $calculFrais;

    public function __construct()
    {
        $this->compteModel          = new CompteModel();
        $this->transactionModel     = new TransactionModel();
        $this->typeModel            = new TypeOperationModel();
        $this->autreOperateurModel  = new AutreOperateurModel();
        $this->calculFrais          = new CalculFrais();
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
    // RETRAIT (V2 : option "inclure les frais")
    // -----------------------------------------------------------------
    public function retrait()
    {
        return view('client/retrait', ['erreur' => session()->getFlashdata('erreur')]);
    }

    public function retraitValider()
    {
        $montant        = (float) $this->request->getPost('montant');
        $inclureFrais   = (bool) $this->request->getPost('inclure_frais');
        $compteId       = session()->get('compte_id');
        $compte         = $this->compteModel->find($compteId);

        if ($montant <= 0) {
            return redirect()->to('/client/retrait')->with('erreur', 'Montant invalide.');
        }

        $type = $this->typeModel->findByCode('retrait');

        try {
            $frais = $this->calculFrais->calculer($type['id'], $montant);
        } catch (\RuntimeException $e) {
            return redirect()->to('/client/retrait')->with('erreur', $e->getMessage());
        }

        if ($inclureFrais) {
            // Cas 1 : l'utilisateur veut recevoir exactement $montant, les frais sont déduits en plus
            $total = $montant + $frais;
            $montantRetire = $montant;
        } else {
            // Cas 2 : l'utilisateur retire $montant, les frais sont déduits du montant
            $total = $montant;
            $montantRetire = $montant - $frais;

            if ($montantRetire <= 0) {
                return redirect()->to('/client/retrait')->with('erreur', 'Montant trop faible pour couvrir les frais.');
            }
        }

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
            'montant'           => $montantRetire,
            'frais'             => $frais,
            'solde_apres'       => $compteApres['solde'],
        ]);

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Retrait de ' . $montantRetire . ' Ar effectué (frais : ' . $frais . ' Ar).');
    }

    // -----------------------------------------------------------------
    // TRANSFERT (V2 : détection automatique interne/externe)
    // -----------------------------------------------------------------
    public function transfert()
    {
        return view('client/transfert', [
            'erreur' => session()->getFlashdata('erreur'),
            'operateurs' => $this->autreOperateurModel->where('actif', 1)->findAll(),
        ]);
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

        $type = $this->typeModel->findByCode('transfert');

        try {
            $frais = $this->calculFrais->calculer($type['id'], $montant);
        } catch (\RuntimeException $e) {
            return redirect()->to('/client/transfert')->with('erreur', $e->getMessage());
        }

        // Détecter si le destinataire est un compte interne ou externe
        $destinataire = $this->compteModel->findByNumero($numeroDest);
        $autreOperateur = null;
        $commissionExterne = 0;

        if ($destinataire !== null) {
            // Transfert interne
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

        // Vérifier si c'est un autre opérateur
        $autreOperateur = $this->autreOperateurModel->trouverParNumero($numeroDest);

        if ($autreOperateur === null || ! $autreOperateur['actif']) {
            return redirect()->to('/client/transfert')->with('erreur', 'Ce numéro n\'a pas de compte chez cet opérateur.');
        }

        // Transfert externe : frais + commission
        $commissionExterne = $this->calculFrais->calculerCommissionExterne($montant, $autreOperateur['commission_pourcentage']);
        $total = $montant + $frais + $commissionExterne;

        if ($compte['solde'] < $total) {
            return redirect()->to('/client/transfert')->with('erreur', 'Solde insuffisant (montant + frais + commission = ' . $total . ' Ar).');
        }

        $db = db_connect();
        $db->transStart();

        $this->compteModel->debiter($compteId, $total);
        $compteApres = $this->compteModel->find($compteId);

        $this->transactionModel->insert([
            'compte_id'             => $compteId,
            'autre_operateur_id'    => $autreOperateur['id'],
            'type_operation_id'     => $type['id'],
            'montant'               => $montant,
            'frais'                 => $frais,
            'commission_externe'    => $commissionExterne,
            'solde_apres'           => $compteApres['solde'],
        ]);

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Transfert de ' . $montant . ' Ar vers ' . $autreOperateur['nom'] . ' effectué (frais : ' . $frais . ' Ar, commission : ' . $commissionExterne . ' Ar).');
    }

    // -----------------------------------------------------------------
    // ENVOI MULTIPLE (V2)
    // -----------------------------------------------------------------
    public function envoiMultiple()
    {
        return view('client/envoi_multiple', [
            'erreur'     => session()->getFlashdata('erreur'),
            'succes'     => session()->getFlashdata('succes'),
            'operateurs' => $this->autreOperateurModel->where('actif', 1)->findAll(),
        ]);
    }

    public function envoiMultipleValider()
    {
        $montantTotal   = (float) $this->request->getPost('montant_total');
        $destinataires  = $this->request->getPost('destinataires');
        $compteId       = session()->get('compte_id');
        $compte         = $this->compteModel->find($compteId);

        if ($montantTotal <= 0) {
            return redirect()->to('/client/envoi_multiple')->with('erreur', 'Montant total invalide.');
        }

        if (empty($destinataires) || ! is_array($destinataires)) {
            return redirect()->to('/client/envoi_multiple')->with('erreur', 'Veuillez ajouter au moins un destinataire.');
        }

        // Nettoyer et valider les numéros
        $numeros = array_filter(array_map('trim', $destinataires), fn($n) => preg_match('/^0[0-9]{9}$/', $n));

        if (empty($numeros)) {
            return redirect()->to('/client/envoi_multiple')->with('erreur', 'Aucun numéro valide.');
        }

        $nombreDestinataires = count($numeros);
        $montantParDestinataire = floor($montantTotal / $nombreDestinataires);
        $reste = $montantTotal - ($montantParDestinataire * $nombreDestinataires);

        if ($montantParDestinataire <= 0) {
            return redirect()->to('/client/envoi_multiple')->with('erreur', 'Montant trop faible pour être réparti.');
        }

        $type = $this->typeModel->findByCode('transfert');

        // Calculer le coût total estimé
        $coutTotal = 0;
        $operations = [];

        foreach ($numeros as $index => $numero) {
            $montantIndividuel = $montantParDestinataire + ($index < $reste ? 1 : 0);

            try {
                $frais = $this->calculFrais->calculer($type['id'], $montantIndividuel);
            } catch (\RuntimeException $e) {
                return redirect()->to('/client/envoi_multiple')->with('erreur', $e->getMessage());
            }

            $destinataire = $this->compteModel->findByNumero($numero);
            $autreOperateur = null;
            $commissionExterne = 0;

            if ($destinataire === null) {
                $autreOperateur = $this->autreOperateurModel->trouverParNumero($numero);
                if ($autreOperateur === null || ! $autreOperateur['actif']) {
                    return redirect()->to('/client/envoi_multiple')->with('erreur', 'Le numéro ' . $numero . ' n\'est pas valide.');
                }
                $commissionExterne = $this->calculFrais->calculerCommissionExterne($montantIndividuel, $autreOperateur['commission_pourcentage']);
            }

            $coutOperation = $montantIndividuel + $frais + $commissionExterne;
            $coutTotal += $coutOperation;

            $operations[] = [
                'numero'             => $numero,
                'montant'            => $montantIndividuel,
                'frais'              => $frais,
                'commission_externe' => $commissionExterne,
                'cout'               => $coutOperation,
                'destinataire'       => $destinataire,
                'autre_operateur'    => $autreOperateur,
            ];
        }

        if ($compte['solde'] < $coutTotal) {
            return redirect()->to('/client/envoi_multiple')->with('erreur', 'Solde insuffisant. Coût total estimé : ' . $coutTotal . ' Ar.');
        }

        // Exécuter toutes les opérations dans une transaction
        $db = db_connect();
        $db->transStart();

        foreach ($operations as $op) {
            $this->compteModel->debiter($compteId, $op['cout']);

            if ($op['destinataire'] !== null) {
                // Interne
                $this->compteModel->crediter($op['destinataire']['id'], $op['montant']);
            }

            $compteApres = $this->compteModel->find($compteId);

            $this->transactionModel->insert([
                'compte_id'             => $compteId,
                'compte_destination_id' => $op['destinataire']['id'] ?? null,
                'autre_operateur_id'    => $op['autre_operateur']['id'] ?? null,
                'type_operation_id'     => $type['id'],
                'montant'               => $op['montant'],
                'frais'                 => $op['frais'],
                'commission_externe'    => $op['commission_externe'],
                'solde_apres'           => $compteApres['solde'],
            ]);
        }

        $db->transComplete();

        return redirect()->to('/client/solde')->with('succes', 'Envoi multiple effectué vers ' . $nombreDestinataires . ' destinataires.');
    }
}
