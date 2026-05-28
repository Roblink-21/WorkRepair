<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FollowUp;

class FollowUpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        
        //se crean 10 seguimientos
        FollowUp::factory()->count(50)->create();
    }
}
