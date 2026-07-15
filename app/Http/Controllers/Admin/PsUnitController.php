<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PsUnit;
use Illuminate\Http\Request;

class PsUnitController extends Controller
{
    public function index()
    {
        $units = PsUnit::all();
        return view('admin.units.index', compact('units'));
    }
}
