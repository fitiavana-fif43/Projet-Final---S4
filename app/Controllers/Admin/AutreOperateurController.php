<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AutreOperateurModel;

class AutreOperateurController extends BaseController
{
    protected AutreOperateurModel $model;

    public function __construct()
    {
        $this->model = new AutreOperateurModel();
    }

    public function index()
    {
        return view('admin/autres_operateurs', [
            'operateurs' => $this->model->findAll(),
            'erreur'     => session()->getFlashdata('erreur'),
            'succes'     => session()->getFlashdata('succes'),
        ]);
    }

    public function ajouter()
    {
        $nom                     = trim((string) $this->request->getPost('nom'));
        $prefixe                 = trim((string) $this->request->getPost('prefixe'));
        $commissionPourcentage   = (float) $this->request->getPost('commission_pourcentage');

        if ($nom === '' || $prefixe === '' || ! preg_match('/^[0-9]{3}$/', $prefixe)) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Nom et préfixe (3 chiffres) obligatoires.');
        }

        if ($commissionPourcentage < 0 || $commissionPourcentage > 100) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'La commission doit être entre 0 et 100%.');
        }

        if ($this->model->where('prefixe', $prefixe)->first()) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Ce préfixe existe déjà.');
        }

        $this->model->insert([
            'nom'                    => $nom,
            'prefixe'                => $prefixe,
            'commission_pourcentage' => $commissionPourcentage,
            'actif'                  => 1,
        ]);

        return redirect()->to('/admin/autres_operateurs')->with('succes', 'Opérateur ajouté.');
    }

    public function modifier(int $id)
    {
        $operateur = $this->model->find($id);

        if (! $operateur) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Opérateur introuvable.');
        }

        $nom                     = trim((string) $this->request->getPost('nom'));
        $prefixe                 = trim((string) $this->request->getPost('prefixe'));
        $commissionPourcentage   = (float) $this->request->getPost('commission_pourcentage');
        $actif                   = (int) $this->request->getPost('actif');

        if ($nom === '' || $prefixe === '' || ! preg_match('/^[0-9]{3}$/', $prefixe)) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Nom et préfixe (3 chiffres) obligatoires.');
        }

        if ($commissionPourcentage < 0 || $commissionPourcentage > 100) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'La commission doit être entre 0 et 100%.');
        }

        $existing = $this->model->where('prefixe', $prefixe)->where('id !=', $id)->first();
        if ($existing) {
            return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Ce préfixe est déjà utilisé par un autre opérateur.');
        }

        $this->model->update($id, [
            'nom'                    => $nom,
            'prefixe'                => $prefixe,
            'commission_pourcentage' => $commissionPourcentage,
            'actif'                  => $actif,
        ]);

        return redirect()->to('/admin/autres_operateurs')->with('succes', 'Opérateur modifié.');
    }

    public function supprimer(int $id)
    {
        $operateur = $this->model->find($id);

        if ($operateur) {
            $this->model->delete($id);

            return redirect()->to('/admin/autres_operateurs')->with('succes', 'Opérateur supprimé.');
        }

        return redirect()->to('/admin/autres_operateurs')->with('erreur', 'Opérateur introuvable.');
    }

    public function basculer(int $id)
    {
        $operateur = $this->model->find($id);

        if ($operateur) {
            $this->model->update($id, ['actif' => $operateur['actif'] ? 0 : 1]);
        }

        return redirect()->to('/admin/autres_operateurs');
    }
}
