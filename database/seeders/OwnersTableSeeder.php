<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Owner;

class OwnersTableSeeder extends Seeder
{
    public function run()
    {
        Owner::factory()->count(10)->create();
    }
}
