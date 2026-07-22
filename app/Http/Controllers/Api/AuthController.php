<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
public function register(Request $request)
{
    $rules = [
        'first_name' => 'required|string|max:45',
        'last_name' => 'required|string|max:45',
        'company' => ['required', 'string', 'max:50', 'unique:users'],
        'address' => ['required', 'string', 'max:50'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'personal_phone' => ['required', 'string', 'max:10'],
        'home_phone' => ['required', 'string', 'max:9'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'password_confirmation' => ['required'],
    ];

    $input = $request->only('first_name', 'last_name', 'company', 'personal_phone', 'home_phone', 'address', 'email', 'password', 'password_confirmation');
    
    $validator = Validator::make($input, $rules);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Obtener el rol 'technical'
        $technical_role = Role::where('name', 'technical')->first();
        
        if (!$technical_role) {
            // Mostrar todos los roles disponibles para debugging
            $available_roles = Role::all(['id', 'name'])->toArray();
            return response()->json([
                'success' => false,
                'message' => 'Rol "technical" no encontrado',
                'available_roles' => $available_roles,
                'debug' => 'Verifica el nombre exacto del rol en la base de datos'
            ], 404);
        }

        // Crear usuario con el role_id
        $user = User::create([
            'role_id' => $technical_role->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'company' => $request->company,
            'email' => $request->email,
            'personal_phone' => $request->personal_phone,
            'home_phone' => $request->home_phone,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'state' => 1, // Activo por defecto
        ]);

        // Crear avatar
        $user->image()->create([
            'path' => $user->generateAvatarUrl(),
        ]);
        
        // Crear token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Retornar respuesta consistente con login
        return response()->json([
            'success' => true,
            'message' => 'Register successful',
            'user' => new UserResource($user),
            'token' => $token
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error en el registro',
            'error' => $e->getMessage()
        ], 500);
    }
}

  //Funcion para realizar login
    public function login(LoginRequest $request)
    {
        //Ejecuta el metodo de la clase LoginRequest
        $request->authenticate();
        //Toma el usuario del request
        $user = $request->user();
        //Se crea un token
        //$token = $user->createToken('token-name')->plainTextToken;
        $token = $user->createToken('auth_token')->plainTextToken;
        //Se procede a realizar la respuesta
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => new UserResource($user),
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado'
            ], 401);
        }

        // Eliminar todos los tokens del usuario
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

}