<?php

namespace App\Controllers;

use App\Models\AutreOperateurModel;
use App\Models\CompteModel;
use App\Models\PrefixeModel;

class AuthController extends BaseController
{
    /**
     * Formulaire de connexion (numéro de téléphone uniquement).
     */
    public function login()
    {
        return view('client/login', [
            'erreur' => session()->getFlashdata('erreur'),
        ]);
    }

    /**
     * Traite la connexion : vérifie le préfixe (interne ou externe), crée le compte si besoin, ouvre la session.
     */
    public function authentifier()
    {
        $numero = trim((string) $this->request->getPost('numero_telephone'));

        if (! preg_match('/^0[0-9]{9}$/', $numero)) {
            return redirect()->to('/login')->with('erreur', 'Numéro invalide. Format attendu : 0XXXXXXXXX.');
        }

        $prefixeModel = new PrefixeModel();
        $autreOperateurModel = new AutreOperateurModel();

        // Vérifier d'abord les préfixes internes
        if ($prefixeModel->prefixeValide($numero)) {
            $compteModel = new CompteModel();
            $compte      = $compteModel->trouverOuCreer($numero);

            session()->set([
                'compte_id'        => $compte['id'],
                'numero_telephone' => $compte['numero_telephone'],
            ]);

            return redirect()->to('/client/solde');
        }

        // Vérifier les préfixes des autres opérateurs
        $autreOperateur = $autreOperateurModel->trouverParNumero($numero);

        if ($autreOperateur !== null && $autreOperateur['actif']) {
            return redirect()->to('/login')->with('erreur', 'Ce numéro appartient à l\'opérateur ' . $autreOperateur['nom'] . '. Veuillez utiliser un numéro de notre opérateur.');
        }

        return redirect()->to('/login')->with('erreur', 'Ce préfixe n\'est pas pris en charge par l\'opérateur.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
