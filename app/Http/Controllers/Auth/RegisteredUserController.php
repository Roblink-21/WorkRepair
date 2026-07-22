<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use app\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use app\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
            'company' => 'nullable|string|max:45',
            'address' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'personal_phone' => ['required', 'string', 'max:10'],
            'home_phone' => ['required', 'string', 'max:9'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'birthdate' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'company' => $request->company,
            'email' => $request->email,
            'personal_phone' => $request->personal_phone,
            'home_phone' => $request->home_phone,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'birthdate' => $request->birthdate,
            'state' => 0, // 0 para inactivo, 1 para activo
        ]);

        $technical_role = Role::where('name', 'technical ')->first();

        $technical_role->users()->save($user);

        return response()->json([
            'success' => true, 
            'message' => 'Usuario registrado exitosamente',
            'data' => [
                'user' => $user->load('rol'),
                'token_type' => 'Bearer',
            ]
        ], 201);
    }

}
