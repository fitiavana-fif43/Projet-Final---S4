<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrefixeModel;

class PrefixeController extends BaseController
{
    protected PrefixeModel $model;

    public function __construct()
    {
        $this->model = new PrefixeModel();
    }

    public function index()
    {
        return view('admin/prefixes', [
            'prefixes' => $this->model->findAll(),
            'erreur'   => session()->getFlashdata('erreur'),
            'succes'   => session()->getFlashdata('succes'),
        ]);
    }

    public function ajouter()
    {
        $prefixe = trim((string) $this->request->getPost('prefixe'));
        $nom     = trim((string) $this->request->getPost('nom'));

        if (! preg_match('/^[0-9]{3}$/', $prefixe)) {
            return redirect()->to('/admin/prefixes')->with('erreur', 'Le préfixe doit contenir exactement 3 chiffres.');
        }

        if ($this->model->where('prefixe', $prefixe)->first()) {
            return redirect()->to('/admin/prefixes')->with('erreur', 'Ce préfixe existe déjà.');
        }

        $this->model->insert(['prefixe' => $prefixe, 'nom' => $nom, 'actif' => 1]);

        return redirect()->to('/admin/prefixes')->with('succes', 'Préfixe ajouté.');
    }

    public function modifier(int $id)
    {
        $prefixe = $this->model->find($id);

        if (! $prefixe) {
            return redirect()->to('/admin/prefixes')->with('erreur', 'Préfixe introuvable.');
        }

        $nom     = trim((string) $this->request->getPost('nom'));
        $actif   = (int) $this->request->getPost('actif');

        $this->model->update($id, [
            'nom'   => $nom,
            'actif' => $actif,
        ]);

        return redirect()->to('/admin/prefixes')->with('succes', 'Préfixe modifié.');
    }

    public function basculer(int $id)
    {
        $prefixe = $this->model->find($id);

        if ($prefixe) {
            $this->model->update($id, ['actif' => $prefixe['actif'] ? 0 : 1]);
        }

        return redirect()->to('/admin/prefixes');
    }

    public function supprimer(int $id)
    {
        $this->model->delete($id);

        return redirect()->to('/admin/prefixes')->with('succes', 'Préfixe supprimé.');
    }
}
