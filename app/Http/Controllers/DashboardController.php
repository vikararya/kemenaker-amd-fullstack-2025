<?php
namespace App\Http\Controllers;
use App\Models\Owner;
use App\Models\Pet;
use App\Models\Checkup;
use App\Models\Treatment;


class DashboardController extends Controller
{
   public function index()
{
    $totalOwners = Owner::count();
    $totalPets = Pet::count();
    $totalCheckups = Checkup::count();

    $recentCheckups = Checkup::with('pet.owner')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalOwners',
        'totalPets',
        'totalCheckups',
        'recentCheckups'
    ));
}

}
