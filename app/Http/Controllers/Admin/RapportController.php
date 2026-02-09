<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RapportController extends Controller
{
    public function ventes()
    {
        return view('admin.rapports.ventes');
    }

    public function statistiques()
    {
        return view('admin.rapports.statistiques');
    }
}