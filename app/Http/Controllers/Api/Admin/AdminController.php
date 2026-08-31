<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Role;
use App\Models\User;
use App\Http\Middleware\ActiveUser;

class AdminController extends Controller
{
     public function __construct()
    {
        $this->middleware('can:manage-admin');
        
        $this->middleware(ActiveUser::class);
        
        //$this->middleware('verify.user.role:admin')->except('update', 'show', 'destroy');
    }

    public function allUsers()
    {
        $users = User::all();

        return response()->json([
            'users' => $users,
        ], 200);
    }

    public function usersRole()
    {
        
        $technical_rol = Role::where('name', 'technical')->first();

        $technical_users = $technical_rol->users()->where('state', '1')->get();

        return response()->json([
            'technical_users' => $technical_users,
        ], 200);
    }

    
    public function activeRole(string $id)
    {
        $user = User::find($id);
        $technical_role = Role::where('name', 'technical')->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        } else if ($user->role_id !== $technical_role->id) {
            return response()->json(['message' => 'User is not a technical user'], 400);
        }

        //$user->active = !$user->active;
        //$user->save();
        $company_role = Role::where('name', 'Company')->first();

        $company_role->users()->save($user);

        return response()->json([
            'message' => 'User changed to company role successfully',
            'user' => $user,
        ], 200);
        
    }

   
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->state = 0; // Set the state to 0 (inactive)
        $user->save();

        return response()->json([
            'message' => 'User deactivated successfully',
        ], 200);
    }
}
