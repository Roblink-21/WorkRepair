<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Equipment;
use App\Models\User;
use App\Models\FollowUp;
class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $equipments = Equipment::all()->shuffle();
        $users = User::whereHas('role', function ($query) {
    $query->whereIn('name', ['company', 'technical']);
})->get();
        $followUps = FollowUp::all()->shuffle();

        Order::factory(50)->make()->each(function ($order, $index) use ($equipments, $users, $followUps) {
    $order->equipment_id = $equipments[$index % $equipments->count()]->id;
    $order->user_id = $users->random()->id;
    $order->follow_up_id = $followUps[$index % $followUps->count()]->id; // ← Por índice
    $order->save();
});
        
    }
}

