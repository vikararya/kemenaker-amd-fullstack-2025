<?php
namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('owner')->latest()->paginate(12);
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $owners = Owner::where('phone_verified', 1)->orderBy('name')->get(['id','name','phone']);
        return view('pets.create', compact('owners'));
    }

  public function store(Request $request)
{
    $request->validate([
        'raw_input' => 'required|string',
        'owner_id'  => 'required|exists:owners,id'
    ]);

    // Normalize whitespace
    $raw = preg_replace('/\s+/', ' ', trim($request->raw_input));
    $parts = explode(' ', $raw);

    if (count($parts) < 4) {
        return back()->withErrors(['raw_input'=>'Format input tidak valid. Gunakan: NAMA JENIS USIA BERAT'])->withInput();
    }

    $name = strtoupper($parts[0]);
    $species = strtoupper($parts[1]);

    // Ambil angka dari usia
    if (!preg_match('/(\d+)/', $parts[2], $am)) {
        return back()->withErrors(['raw_input'=>'Format usia tidak valid'])->withInput();
    }
    $age = intval($am[1]);

    // Ambil angka dari berat
    $weightRaw = str_replace(',', '.', $parts[3]);
    if (!preg_match('/(\d+(\.\d+)?)/', $weightRaw, $wm)) {
        return back()->withErrors(['raw_input'=>'Format berat tidak valid'])->withInput();
    }
    $weight = floatval($wm[1]);

    // Duplicate check
    $exists = Pet::where('owner_id', $request->owner_id)
        ->where('name', $name)
        ->where('species', $species)
        ->exists();
    if ($exists) {
        return back()->withErrors(['raw_input'=>'Hewan ini sudah ada untuk pemilik tersebut'])->withInput();
    }

    // Generate pet_code
    $time = now()->format('Hi');
    $ownerPart = str_pad($request->owner_id, 4, '0', STR_PAD_LEFT);
    $seq = Pet::where('owner_id', $request->owner_id)->count() + 1;
    $seqPadded = str_pad($seq, 4, '0', STR_PAD_LEFT);
    $pet_code = $time . $ownerPart . $seqPadded;

    Pet::create([
        'owner_id' => $request->owner_id,
        'name'     => $name,
        'species'  => $species,
        'age'      => $age,
        'weight'   => $weight,
        'pet_code' => $pet_code
    ]);

    return redirect()->route('pets.index')->with('success','Hewan berhasil disimpan.');
}

    public function edit(Pet $pet)
    {
        $owners = Owner::where('phone_verified',1)->orderBy('name')->get(['id','name']);
        return view('pets.edit', compact('pet','owners'));
    }

    public function update(Request $request, Pet $pet)
    {
        $request->validate([
            'owner_id' => 'required|exists:owners,id',
            'name' => 'required|string|max:150',
            'species' => 'required|string|max:100',
            'age' => 'required|integer',
            'weight' => 'required|numeric'
        ]);

        // Convert name/species uppercase, clean weight/age
        $name = strtoupper(trim(preg_replace('/\s+/', ' ', $request->name)));
        $species = strtoupper(trim(preg_replace('/\s+/', ' ', $request->species)));
        $age = intval($request->age);
        $weight = floatval(str_replace(',', '.', $request->weight));

        // duplicate check (exclude current)
        $exists = Pet::where('owner_id', $request->owner_id)
            ->where('name', $name)
            ->where('species', $species)
            ->where('id','<>',$pet->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name'=>'Hewan serupa sudah ada untuk pemilik ini'])->withInput();
        }

        $pet->update([
            'owner_id'=>$request->owner_id,
            'name'=>$name,
            'species'=>$species,
            'age'=>$age,
            'weight'=>$weight
        ]);

        return redirect()->route('pets.index')->with('success','Data hewan diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();
        return redirect()->route('pets.index')->with('success','Hewan dihapus.');
    }
}
