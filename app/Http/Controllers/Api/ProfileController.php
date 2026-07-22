<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
   private string $ui_avatar_api = "https://ui-avatars.com/api/?name=*+*&size=128";

    public function show($id)
    {
        $user = User::find($id);

       if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    return response()->json(['user' => new ProfileResource($user), 'message' => 'User found'], 200);

    }

    public function showInfo()
    {
        $user = Auth::user();

        return response()->json([
            'user' => new ProfileResource($user),
            'avatar' => $user->image ? $user->image->getUrl() : null,
            ], 200);
    }


    //Actualizacion de datos del Usuario
    //Actualizar Username

   /*  public function updateUsername(Request $request)
    {

        $request->validate([      
            'username' => ['required', 'string', 'min:3', 'max:20', 'unique:users'],
        ]);


        $user = User::findOrFail(Auth::id());

        $user->company = $request['username'];

        $user->save();

        return [
            'message' => 'Username update successfully!'
        ];
    } */

    //Actualizar datos

    public function update(Request $request)
    {

        $request->validate([
            'first_name' => ['nullable', 'string', 'alpha','min:3', 'max:35'],
            'last_name' => ['nullable', 'string', 'min:3', 'max:35'],
            'birthdate' => ['nullable', 'string', 'date_format:d/m/Y',
            'after_or_equal:' . date('Y-m-d', strtotime('-70 years')),
            'before_or_equal:' . date('Y-m-d', strtotime('-18 years'))],
            'personal_phone' => ['nullable', 'numeric', 'digits:10'],
            'home_phone' => ['nullable', 'numeric', 'digits:9'],
            'address' => ['nullable', 'string', 'min:5', 'max:50'],
        ]);

        $user = User::findOrFail(Auth::id());

        // Tomar solo los campos que se permiten actualizar
        $input = $request->only([
            'first_name',
            'last_name',
            'birthdate',
            'personal_phone',
            'home_phone',
            'address',
        ]);

        // Si birthdate está presente y no es nulo, convertir formato
        if (array_key_exists('birthdate', $input) && !is_null($input['birthdate']) && $input['birthdate'] !== '') {
            $input['birthdate'] = $this->verifyDateFormat($input['birthdate']);
        } else {
            // Si no se envió birthdate, eliminar para no sobreescribir
            unset($input['birthdate']);
        }

        // Eliminar campos no enviados (null o cadena vacía) para evitar sobreescribir valores existentes
        $input = array_filter($input, function ($value) {
            return !is_null($value) && $value !== '';
        });

        // Rellenar y guardar sólo los campos proporcionados
        if (!empty($input)) {
            $user->fill($input);
            $user->save();

            // actualizar avatar solo si cambió el nombre
            if (array_key_exists('first_name', $input) || array_key_exists('last_name', $input)) {
                $this->updateUIAvatar($user);
            }
        }

        return [
            'message' => 'Profile update successfully!'
        ];
    }

    private function updateUIAvatar(User $user): void
    {
        $user_image = $user->image;
        $image_path = $user_image->path;
        if (Str::startsWith($image_path, 'https://')) {
            $user_image->path = Str::replaceArray(
                '*',
                [
                    $user->first_name,
                    $user->last_name
                ],
                $this->ui_avatar_api
            );
            $user_image->save();
        }
    }

    private function verifyDateFormat(?string $date): ?string
    {
        return isset($date)
            ? $this->changeDateFormat($date, 'd/m/Y')
            : null;
    }


    public static function changeDateFormat(
        string $date,
        string $date_format,
        string $expected_format = 'Y-m-d'
    ): string
    {
        return Carbon::createFromFormat($date_format, $date)->format($expected_format);
    }

    //Actualizar contraseña
    public function changePassword(Request $request)
    {
        $rules =[
            'current_password' => ['required', 'string', 'max:255'],
            'password' => [
                'required',
                'string',
                Password::min(6)->mixedCase()->numbers()->symbols(),
                'confirmed',
                'max:255'
            ],
            'password_confirmation' => ['required']
        ];

         $user = User::findOrFail(Auth::id());

        $input = $request->only('current_password', 'password', 'password_confirmation');

        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'error' => $validator->messages()]);
        }

        //Se debe verificar si la pass coincide con la del usuario
        if(!$this->checkPassword($request->input('current_password'), $user->password)){

            throw ValidationException::withMessages([
                'current_password' => 'No es su password actual',
            ]);
        }


        $user->password = Hash::make($request->password);
        $user->save();

        return [
            'message' => 'Password update successfully!'
        ];
    }

    // Verificar si la contraseña actual coincide con la del usuario
    public function checkPassword(string $current_password, string $user_password): bool
    {
        return Hash::check($current_password, $user_password);

    }

    public function showAvatar()
    {
        $user = User::findOrFail(Auth::id());
        $avatarUrl = $user->image->path;

        return response()->json(['avatar' => $avatarUrl]);
    }

    public function updateAvatar(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,png,jpeg', 'max:512']
        ]);
        // falta implementar respuesta de error.

        $user->updateImage($request['image'], 'avatars');
        
        return [
            'message' => 'Avatar update successfully!'
        ];
    }


    //mostrar las ordenes del usuario logueado 
    public function notice(){

        $user = Auth::user();

        $index = $user->id;

       $orders = Order::where('user_id', $index)
    ->whereIn('status', [0, 1, 2, 3])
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
}
