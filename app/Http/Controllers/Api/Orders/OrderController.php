<?php

namespace App\Http\Controllers\Api\Orders;

use Illuminate\Routing\Controller;
use App\Models\customer as Customer;
use App\Models\equipment as Equipment;
use App\Models\Order;
use App\Models\followUp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Http\Middleware\ActiveUser;

class OrderController extends Controller
{


    public function __construct()
    {
        $this->middleware('can:manage-directors')->except('notice');
        
        $this->middleware(ActiveUser::class);
        
        //$this->middleware('verify.user.role:admin')->except('update', 'show', 'destroy');
    }

    /**
     * Display a listing of the resource.
     */
    //mostrar las ordenes del usuario logueado 
    public function notice(){

        $user = Auth::user();

        $index = $user->id;

       $orders = Order::where('user_id', $index)
    ->whereIn('status', [0, 1, 2, 3, 4])
    ->get()
    ->groupBy('status')
    ->toArray();

$orders_created = $orders[0] ?? [];
$orders_progress = $orders[1] ?? [];
$orders_finished = $orders[2] ?? [];
$orders_cancel = $orders[3] ?? [];

return [
    'created' => empty($orders_created) ? 'No records' : $orders_created,
    'progress' => empty($orders_progress) ? 'No records' : $orders_progress,
    'finished' => empty($orders_finished) ? 'No records' : $orders_finished,
    'cancelled' => empty($orders_cancel) ? 'No records' : $orders_cancel,
];
    }

    public function store(Request $request)
    {
       $validator = Validator::make($request->all(),[
            'name'=> ['required', 'string', 'min:3', 'max:45'],
            'description' => ['nullable', 'string', 'min:10', 'max:255'],
            'customer' => ['required', 'array'],
            'customer.firstname' => ['required', 'string', 'min:3', 'max:45'],
            'customer.lastname' => ['required', 'string', 'min:3', 'max:45'],
            'customer.phone' => ['required', 'string', 'max:20'],
            'customer.email' => ['required', 'string', 'email', 'max:100'],
            'customer.address' => ['required', 'string', 'max:100'],
            'equipment' => ['required', 'array'],
            'equipment.name' => ['required', 'string', 'min:3', 'max:45'],
            'equipment.codeEquipment' => ['required', 'string', 'min:3', 'max:45'],
            'equipment.typeEquipment' => ['required', 'string', 'min:3', 'max:45'],
            'equipment.brand' => ['required', 'string', 'min:3', 'max:45'],
            'equipment.model' => ['required', 'string', 'min:3', 'max:45'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            return DB::transaction(function () use ($request) {
                $user = Auth::user();

                $customerData = $request->input('customer');
                $customer = Customer::create([
                    'firstname' => $customerData['firstname'],
                    'lastname' => $customerData['lastname'],
                    'phone' => $customerData['phone'],
                    'email' => $customerData['email'],
                    'address' => $customerData['address'],
                ]);

                $equipmentData = $request->input('equipment');
                $equipment = Equipment::create([
                    'name' => $equipmentData['name'],
                    'codeEquipment' => $equipmentData['codeEquipment'],
                    'typeEquipment' => $equipmentData['typeEquipment'],
                    'brand' => $equipmentData['brand'],
                    'model' => $equipmentData['model'],
                    'customer_id' => $customer->id,
                ]);

                $order = Order::create([
                    'name' => $request->input('name'),
                    'entry_date' => now()->toDateString(),
                    'description_trouble' => $request->input('description'),
                    'status' => '0',
                    'equipment_id' => $equipment->id,
                    'user_id' => $user->id,
                    'follow_up_id' => null,
                ]);

                $followUp = followUp::create([
                    'order_id' => $order->id,
                    'description' => 'Seguimiento inicial',
                    'state' => 1,
                ]);

                $order->follow_up_id = $followUp->id;
                $order->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Order created successfully',
                    'order' => $order,
                    'equipment' => $equipment,
                    'customer' => $customer,
                    'follow_up' => $followUp,
                    'order_id' => $order->id,
                ], 201);
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo crear la orden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $userA = Auth::id();
        $userP = Order::find($id) -> user_id;

        if($userA === $userP){
            return Order::find($id);
        } else {

            return [
                'message' => 'is not your order'
            ];

        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(),[
            'name'=> ['required', 'string', 'min:3', 'max:45'],
            'description' => ['nullable', 'string', 'min:10', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $userA = Auth::id();
        $userP = Order::find($id) -> user_id;

        if($userA === $userP){
            $order = Order::find($id);
            $order->name = $request->input('name');
            $order->description_trouble = $request->input('description');
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully',
                'order' => $order
            ], 200);
        } else {

            return [
                'message' => 'is not your order'
            ];

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function cancel(string $id)
    {
        $post = Order::find($id);
        $value = $post -> id;
        $state = $post->status;
        if($state == 0){
            
            Order::where('id', $value) ->update(['status' => '3' ]);

            return [
                'message' => 'order cancelled'
            ];
            
        }
        elseif ($state == 3){
           
            return [
                'message' => 'Order already cancelled'
            ];
        }
    
    }
}
