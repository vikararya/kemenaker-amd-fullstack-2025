<?php
namespace App\Http\Controllers;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::latest()->paginate(10);
        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        return view('owners.create');
    }

    public function store(Request $r)
    {
        $r->validate([
            'name'=>'required|string|max:150',
            'phone'=>'required|string|unique:owners,phone',
            'phone_verified'=>'nullable|boolean',
            'address'=>'nullable|string'
        ]);

        Owner::create([
            'name'=>$r->name,
            'phone'=>$r->phone,
            'phone_verified'=> $r->phone_verified ? 1 : 0,
            'address'=>$r->address
        ]);

        return redirect()->route('owners.index')->with('success','Pemilik tersimpan.');
    }

    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    public function update(Request $r, Owner $owner)
    {
        $r->validate([
            'name'=>'required|string|max:150',
            'phone'=>'required|string|unique:owners,phone,'.$owner->id,
            'phone_verified'=>'nullable|boolean',
            'address'=>'nullable|string'
        ]);

        $owner->update([
            'name'=>$r->name,
            'phone'=>$r->phone,
            'phone_verified'=>$r->phone_verified ? 1 : 0,
            'address'=>$r->address
        ]);

        return redirect()->route('owners.index')->with('success','Data pemilik diperbarui.');
    }

    public function destroy(Owner $owner)
    {
        $owner->delete();
        return redirect()->route('owners.index')->with('success','Pemilik dihapus.');
    }
}
