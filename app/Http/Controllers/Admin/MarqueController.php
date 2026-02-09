<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marque;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MarqueController extends Controller
{
    public function index()
    {
        $marques = Marque::all();
        return view('admin.marques.index', compact('marques'));
    }
}