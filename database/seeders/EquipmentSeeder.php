<?php

namespace Database\Seeders;

use App\Models\equipment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\customer as ModelsCustomer;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $customers = Customer::all();

        Equipment::factory(50)->make()->each(function ($equipment) use ($customers) {
                 $equipment->customer_id = $customers->random()->id;
                $equipment->save();
        });
    }
}
