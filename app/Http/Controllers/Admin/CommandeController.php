<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CommandeController extends Controller
{
    public function index()
    {
        return view('admin.commandes.index');
    }
}