<?php

namespace App\Http\Controllers\Api\Equipment;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\equipment as Equipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Middleware\ActiveUser;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
   

 public function __construct()
    {
        $this->middleware('can:manage-directors');

        $this->middleware('can:manage-technical');

        $this->middleware(ActiveUser::class);
        
        //$this->middleware('verify.user.role:admin')->except('update', 'show', 'destroy');
    }



    public function index()
    {
        $user = Auth::user();

        $index = $user->id;

        $equipments = Equipment::with('images')
             ->whereHas('order', function ($query) use ($index) {
               $query->where('user_id', $index);
         })->get();
        

        //$equipments->load('image');

        return response()->json([
            'Equipment' => empty($equipments) ? 'No records' : $equipments,
            'message' => 'Equipments found'
        ], 200);
        
    }

    public function imagesStore(Request $request, string $id)
    {
       $equipment = Equipment::findOrFail($id);

       $request->validate([
        'image' => 'required|array',
        'image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Valida cada archivo del array
       ]);

        if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            // Guardar imagen en storage/app/public/equipments
            $path = $image->store('equipments', 'public');
            // Crear el registro hijo asociado al equipo
            $equipment->images()->create([
               'path' => $path,
            ]);
           }
        }

        // 3. Recargar la relación de imágenes en el modelo para incluir las nuevas
           $equipment->load('images');

        return response()->json([
            'success' => true,
            'message' => 'Image uploaded successfully',
            'equipment' => $equipment,
            'images' => empty($equipment->images) ? 'No images' : $equipment->images
        ], 200); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         //Verificar si el cliente pertenece al usuario logueado
        $userId = Auth::id();
    // Buscar el FollowUp por su ID garantizando que la orden pertenezca al usuario logueado
    $equipment = Equipment::where('id', $id)
        ->whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->first();
    if (!$equipment) {
        return response()->json(['message' => 'Equipment not found or unauthorized'], 404);
    }
    return response()->json([
        'equipment' => $equipment,
        'images' => empty($equipment->images) ? 'No images' : $equipment->images,
        'message' => 'Equipment found'
    ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(),[
            'name'=> ['nullable', 'string', 'min:3', 'max:45'],
            'codeEquipment' => ['nullable', 'string', 'min:3', 'max:45'],
            'typeEquipment' => ['nullable', 'string', 'min:3', 'max:45'],
            'brand' => ['nullable', 'string', 'min:3', 'max:45'],
            'model' => ['nullable', 'string', 'min:3', 'max:45'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $userA = Auth::id();
        $userP = Equipment::find($id) -> order-> user_id;

       if($userA === $userP){


            $equipment = Equipment::find($id);

            // Tomar solo los campos que se permiten actualizar
            $input = $request->only([
               'name',
               'codeEquipment',
               'typeEquipment',
               'brand',
               'model',
          ]);

           // Eliminar campos no enviados (null o cadena vacía) para evitar sobreescribir valores existentes
        $input = array_filter($input, function ($value) {
            return !is_null($value) && $value !== '';
        });

             // Rellenar y guardar sólo los campos proporcionados
        if (!empty($input)) {
            $equipment->fill($input);
            $equipment->save();
        }

            return response()->json([
                'success' => true,
                'message' => 'Equipment updated successfully',
                'equipment' => $equipment
            ], 200);
        } else {

            return response()->json([
                'success' => false,
                'message' => 'is not your equipment'
            ], 403);

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyImage(string $id)
    {
        $image = \App\Models\Image::find($id);

        if (!$image) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        // Eliminar la imagen del almacenamiento
        Storage::disk('public')->delete($image->path);

        // Eliminar el registro de la base de datos
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully'
        ], 200);
       
    }
}
