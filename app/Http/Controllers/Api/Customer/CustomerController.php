<?php

namespace App\Http\Controllers\Api\Customer;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Equipment;
use Illuminate\Http\Request;
use App\Http\Middleware\ActiveUser;


class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage-directors');

        $this->middleware('can:manage-technical');

        $this->middleware(ActiveUser::class);
        
        //$this->middleware('verify.user.role:admin')->except('update', 'show', 'destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $index = $user->id;

        $equipments = Equipment::whereHas('order', function ($query) use ($index) {
               $query->where('user_id', $index);
         })->pluck('customer_id');

        $customers = Customer::whereIn('id', $equipments)
        ->get();
    
        return response()->json(['customers' => $customers, 'message' => 'Customers found'], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
   /*  public function store(Request $request, string $id)
    {
        $validator = Validator::make($request->all(),[
            'name'=> ['required', 'string', 'min:3', 'max:45'],
            'phone' => ['required', 'string', 'max:10'],
            'address' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:customers'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $customer = new Customer([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'email' => $request->input('email'),
        ]);

        $customer->user_id = $id;
        $customer->save();

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully',
            'customer' => $customer
        ], 201);
    } */

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json(['customer' => $customer], 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        //Verificar si el cliente pertenece al usuario logueado
        $userA = Auth::id();
       $userP = Order::whereHas('equipment', function ($query) use ($id) {
            $query->where('customer_id', $id);
        })->value('user_id');

        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }else if($userA !== $userP){
            return response()->json(['message' => 'Customer does not belong to the logged-in user'], 403);
        }

        $validator = Validator::make($request->all(),[
            'firstname'=> ['nullable', 'string', 'min:3', 'max:45'],
            'lastname'=> ['nullable', 'string', 'min:3', 'max:45'],
            'phone' => ['nullable', 'string', 'max:10'],
            'address' => ['nullable', 'string', 'min:3', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:customers,id,'.$customer->id],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }


        // Tomar solo los campos que se permiten actualizar
            $input = $request->only([
               'firstname',
               'lastname',
               'phone',
               'address',
               'email'
          ]);

          // Eliminar campos no enviados (null o cadena vacía) para evitar sobreescribir valores existentes
        $input = array_filter($input, function ($value) {
            return !is_null($value) && $value !== '';
        });

             // Rellenar y guardar sólo los campos proporcionados
        if (!empty($input)) {
            $customer->fill($input);
            $customer->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
