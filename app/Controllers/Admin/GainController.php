<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class GainController extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();

        return view('admin/gains', [
            'gainsOperateur' => $transactionModel->gainsOperateurParType(),
            'gainsExterne'   => $transactionModel->gainsExterneParOperateur(),
            'gainTotal'      => $transactionModel->gainTotal(),
        ]);
    }
}