<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Editorial;

class EditorialController extends Controller
{
    public function index()
    {
        $editorials = Editorial::all();
        return view('admin.editorials.index', compact('editorials'));
    }
}