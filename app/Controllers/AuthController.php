<?php

namespace App\Controllers;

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
     * Traite la connexion : vérifie le préfixe, crée le compte si besoin, ouvre la session.
     */
    public function authentifier()
    {
        $numero = trim((string) $this->request->getPost('numero_telephone'));

        if (! preg_match('/^0[0-9]{9}$/', $numero)) {
            return redirect()->to('/login')->with('erreur', 'Numéro invalide. Format attendu : 0XXXXXXXXX.');
        }

        $prefixeModel = new PrefixeModel();

        if (! $prefixeModel->prefixeValide($numero)) {
            return redirect()->to('/login')->with('erreur', 'Ce préfixe n\'est pas pris en charge par l\'opérateur.');
        }

        $compteModel = new CompteModel();
        $compte      = $compteModel->trouverOuCreer($numero);

        session()->set([
            'compte_id'        => $compte['id'],
            'numero_telephone' => $compte['numero_telephone'],
        ]);

        return redirect()->to('/client/solde');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}