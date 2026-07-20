<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CompteModel;

class CompteController extends BaseController
{
    public function index()
    {
        $compteModel = new CompteModel();

        return view('admin/comptes', [
            'comptes' => $compteModel->situationComptes(),
        ]);
    }
}