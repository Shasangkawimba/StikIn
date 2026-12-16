<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PsUnit;
use Illuminate\Http\Request;

class PsUnitController extends Controller
{
    public function index()
    {
        $units = PsUnit::orderBy('created_at', 'desc')->get();

        return view('admin.units.index', compact('units'));
    }

    public function create()
    {
        return view('admin.units.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'price_per_hour' => 'required|numeric|min:1',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        PsUnit::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(PsUnit $unit)
    {
        return view('admin.units.form', compact('unit'));
    }

    public function update(Request $request, PsUnit $unit)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'price_per_hour' => 'required|numeric|min:1',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit berhasil diperbarui.');
    }
}
