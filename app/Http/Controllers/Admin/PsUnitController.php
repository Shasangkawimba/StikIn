<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PsUnitRequest;
use App\Models\PsUnit;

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

    public function store(PsUnitRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        PsUnit::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(PsUnit $unit)
    {
        return view('admin.units.form', compact('unit'));
    }

    public function update(PsUnitRequest $request, PsUnit $unit)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit berhasil diperbarui.');
    }
}
