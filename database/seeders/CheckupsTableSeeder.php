<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Checkup;
use App\Models\Pet;

class CheckupsTableSeeder extends Seeder
{
    public function run()
    {
        $pets = Pet::all();
        foreach ($pets as $pet) {
            if(rand(0,1)){
                Checkup::create([
                    'pet_id'=>$pet->id,
                    'treatment'=>fake()->randomElement(['Vaksin','Grooming','Pemeriksaan']),
                    'notes'=>fake()->sentence(),
                    'date'=>now()->subDays(rand(0,60))->toDateString(),
                ]);
            }
        }
    }
}
