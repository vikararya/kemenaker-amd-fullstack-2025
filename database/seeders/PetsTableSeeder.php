<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Pet;
use App\Models\Owner;

class PetsTableSeeder extends Seeder
{
    public function run()
    {
        $owners = Owner::all();
        foreach ($owners as $owner) {
            // each owner 1-3 pets
            $count = rand(1,3);
            for ($i=0;$i<$count;$i++){
                $name = strtoupper(fake()->firstName());
                $species = strtoupper(fake()->randomElement(['KUCING','ANJING','BURUNG']));
                $age = rand(1,10);
                $weight = rand(1,10) + (rand(0,9)/10);
                $petSeq = $owner->pets()->count() + 1;
                $pet_code = now()->format('Hi') . str_pad($owner->id,4,'0',STR_PAD_LEFT) . str_pad($petSeq,4,'0',STR_PAD_LEFT);
                Pet::create([
                    'owner_id'=>$owner->id,
                    'name'=>$name,
                    'species'=>$species,
                    'age'=>$age,
                    'weight'=>$weight,
                    'pet_code'=>$pet_code
                ]);
            }
        }
    }
}
