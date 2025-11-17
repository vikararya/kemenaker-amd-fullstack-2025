<?php
namespace App\Http\Controllers;
use App\Models\Checkup;
use App\Models\Pet;
use App\Models\Treatment;
use Illuminate\Http\Request;

class CheckupController extends Controller
{
    public function index()
    {
        $checkups = Checkup::with('pet','treatment')->latest()->get();
        return view('checkups.index', compact('checkups'));
    }

  public function create()
{
    $pets = Pet::orderBy('name')->get();

    $usedTreatmentIds = Checkup::pluck('treatment_id')->toArray();
    $treatments = Treatment::whereNotIn('id', $usedTreatmentIds)
                           ->orderBy('name')
                           ->get();

    return view('checkups.create', compact('pets','treatments'));
    
}


    public function store(Request $request)
{
    $request->validate([
        'pet_id' => 'required',
        'treatment_id' => [
            'required',
            function($attribute, $value, $fail) {
                if(\App\Models\Checkup::where('treatment_id', $value)->exists()){
                    $fail('Treatment ini sudah dipakai, buat treatment baru.');
                }
            }
        ],
        'complaint' => 'required',
        'checkup_date' => 'required|date'
    ]);

    Checkup::create($request->all());

    return redirect()->route('checkups.index')->with('success', 'Pemeriksaan berhasil ditambahkan');
}


    public function edit(Checkup $checkup)
    {
        $pets = Pet::orderBy('name')->get();
        $treatments = Treatment::orderBy('name')->get();

        return view('checkups.edit', compact('checkup','pets','treatments'));
    }

    public function update(Request $request, Checkup $checkup)
    {
        $request->validate([
            'pet_id' => 'required',
            'treatment_id' => 'required',
            'complaint' => 'required',
            'checkup_date' => 'required|date'
        ]);

        $checkup->update($request->all());

        return redirect()->route('checkups.index')->with('success', 'Pemeriksaan diperbarui');
    }

    public function destroy(Checkup $checkup)
    {
        $checkup->delete();
        return back()->with('success', 'Pemeriksaan dihapus');
    }
}
