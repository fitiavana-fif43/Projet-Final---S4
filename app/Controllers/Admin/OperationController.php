<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BaremeFraisModel;
use App\Models\TypeOperationModel;

class OperationController extends BaseController
{
    protected TypeOperationModel $typeModel;
    protected BaremeFraisModel $baremeModel;

    public function __construct()
    {
        $this->typeModel   = new TypeOperationModel();
        $this->baremeModel = new BaremeFraisModel();
    }

    /**
     * Liste des types d'opération.
     */
    public function index()
    {
        return view('admin/operations', [
            'types'  => $this->typeModel->findAll(),
            'erreur' => session()->getFlashdata('erreur'),
            'succes' => session()->getFlashdata('succes'),
        ]);
    }

    public function ajouterType()
    {
        $code    = strtolower(trim((string) $this->request->getPost('code')));
        $libelle = trim((string) $this->request->getPost('libelle'));

        if ($code === '' || $libelle === '') {
            return redirect()->to('/admin/operations')->with('erreur', 'Code et libellé obligatoires.');
        }

        if ($this->typeModel->findByCode($code)) {
            return redirect()->to('/admin/operations')->with('erreur', 'Ce code existe déjà.');
        }

        $this->typeModel->insert(['code' => $code, 'libelle' => $libelle, 'actif' => 1]);

        return redirect()->to('/admin/operations')->with('succes', "Type d'opération ajouté.");
    }

    /**
     * Gestion du barème de frais (tranches) d'un type d'opération.
     */
    public function baremes(int $typeId)
    {
        $type = $this->typeModel->find($typeId);

        if (! $type) {
            return redirect()->to('/admin/operations')->with('erreur', 'Type introuvable.');
        }

        return view('admin/baremes', [
            'type'    => $type,
            'baremes' => $this->baremeModel->getByTypeOperation($typeId),
            'erreur'  => session()->getFlashdata('erreur'),
            'succes'  => session()->getFlashdata('succes'),
        ]);
    }

    public function ajouterBareme(int $typeId)
    {
        $min        = (float) $this->request->getPost('montant_min');
        $max        = (float) $this->request->getPost('montant_max');
        $fraisType  = $this->request->getPost('frais_type');
        $valeur     = (float) $this->request->getPost('valeur_frais');

        if ($max <= $min || $valeur < 0 || ! in_array($fraisType, ['fixe', 'pourcentage'], true)) {
            return redirect()->to('/admin/operations/baremes/' . $typeId)->with('erreur', 'Données de tranche invalides.');
        }

        $this->baremeModel->insert([
            'type_operation_id' => $typeId,
            'montant_min'       => $min,
            'montant_max'       => $max,
            'frais_type'        => $fraisType,
            'valeur_frais'      => $valeur,
        ]);

        return redirect()->to('/admin/operations/baremes/' . $typeId)->with('succes', 'Tranche ajoutée.');
    }

    public function modifierBareme(int $id)
    {
        $bareme = $this->baremeModel->find($id);

        if (! $bareme) {
            return redirect()->back()->with('erreur', 'Tranche introuvable.');
        }

        $this->baremeModel->update($id, [
            'montant_min'  => (float) $this->request->getPost('montant_min'),
            'montant_max'  => (float) $this->request->getPost('montant_max'),
            'frais_type'   => $this->request->getPost('frais_type'),
            'valeur_frais' => (float) $this->request->getPost('valeur_frais'),
        ]);

        return redirect()->to('/admin/operations/baremes/' . $bareme['type_operation_id'])->with('succes', 'Tranche modifiée.');
    }

    public function supprimerBareme(int $id)
    {
        $bareme = $this->baremeModel->find($id);

        if ($bareme) {
            $this->baremeModel->delete($id);

            return redirect()->to('/admin/operations/baremes/' . $bareme['type_operation_id'])->with('succes', 'Tranche supprimée.');
        }

        return redirect()->to('/admin/operations');
    }
}