<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\equipment;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
         $users = User::all();

        $users->each(function ($user)
        {
            $user->image()->create([
                'path' => "https://ui-avatars.com/api/?name=$user->first_name+$user->last_name&size=128"
            ]);
        });

        $equipments = Equipment::all();
        $equipments->each(function ($equipment)
        {
            $equipment->image()->create([
                'path' => "https://picsum.photos/id/$equipment->id/200/300"
            ]);
        });
    }
}
