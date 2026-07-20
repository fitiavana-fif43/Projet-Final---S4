<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettlementModel;

class SettlementController extends BaseController
{
    protected SettlementModel $model;

    public function __construct()
    {
        $this->model = new SettlementModel();
    }

    public function index()
    {
        return view('admin/montants_a_envoyer', [
            'settlements' => $this->model->findAllSettlements(),
            'erreur'      => session()->getFlashdata('erreur'),
            'succes'      => session()->getFlashdata('succes'),
        ]);
    }

    public function marquerRegle(int $id)
    {
        $result = $this->model->marquerRegle($id);

        if ($result) {
            return redirect()->to('/admin/montants_a_envoyer')->with('succes', 'Montant marqué comme réglé.');
        }

        return redirect()->to('/admin/montants_a_envoyer')->with('erreur', 'Opérateur introuvable.');
    }
}
