<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treatment;


class TreatmentController extends Controller
{
    public function index()
    {
        $treatments = Treatment::latest()->get();
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        return view('treatments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Treatment::create($request->all());

        return redirect()->route('treatments.index')->with('success', 'Treatment berhasil ditambahkan');
    }

    public function edit(Treatment $treatment)
    {
        return view('treatments.edit', compact('treatment'));
    }

    public function update(Request $request, Treatment $treatment)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $treatment->update($request->all());

        return redirect()->route('treatments.index')->with('success', 'Treatment berhasil diperbarui');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return back()->with('success', 'Treatment dihapus');
    }
}

