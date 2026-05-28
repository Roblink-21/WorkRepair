<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    
    public function run()
    {
        $rol_admin = Role::where('name','admin')->first();
        //se crean 2 usuarios admin
        User::factory()->for($rol_admin)->count(2)->create();

        //se crean 5 usuarios company
        $rol_company = Role::where('name','company')->first();
        User::factory()->for($rol_company)->count(5)->create();

        //se crean 5 usuarios technical
        $rol_technical = Role::where('name','technical')->first();
        User::factory()->for($rol_technical)->count(3)->create();
    }
}
