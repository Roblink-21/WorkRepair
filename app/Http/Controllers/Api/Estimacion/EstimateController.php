<?php

namespace App\Http\Controllers\Api\Estimacion;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EstimateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //mostrar las estimaciones del usuario logueado

        $user = Auth::user();
        $index = $user->id;

        $estimates = FollowUp::whereHas('order', function ($query) use ($index) {
            $query->where('user_id', $index);
        })->get();

        return response()->json([
            'estimates' => empty($estimates) ? 'No records' : $estimates,
            'message' => 'Estimates found'
        ], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Verificar si el cliente pertenece al usuario logueado
        $userId = Auth::id();
    // Buscar el FollowUp por su ID garantizando que la orden pertenezca al usuario logueado
    $estimate = FollowUp::where('id', $id)
        ->whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->first();
    if (!$estimate) {
        return response()->json(['message' => 'Estimate not found or unauthorized'], 404);
    }
    return response()->json([
        'estimate' => $estimate ->load('documents'),
        'message' => 'Estimate found'
    ], 200);
    
    }

    public function documentStore(Request $request, string $estimateId)
    {
         $userId = Auth::id();
    // 1. Buscar el Estimate asegurando que le pertenece al usuario logueado
    $estimate = FollowUp::where('id', $estimateId)
        ->whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->first();
    if (!$estimate) {
        return response()->json([
            'message' => 'Estimate not found or unauthorized'
        ], 404);
    }
    // 2. Si envían 1 solo archivo, lo convertimos a array para procesar todo unificado
    if ($request->hasFile('documents') && !is_array($request->file('documents'))) {
        $request->merge([
            'documents' => [$request->file('documents')]
        ]);
    }
    // 3. Validar archivos (PDF, Word, Imágenes - Máximo 5MB cada uno)
    $request->validate([
        'documents'   => ['required', 'array'],
        'documents.*' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120']
    ]);
    $savedDocuments = [];
    // 4. Guardar cada archivo físicamente y en la base de datos
    if ($request->hasFile('documents')) {
        foreach ($request->file('documents') as $file) {
            
            // Guardar en storage/app/public/documents/estimates
            $path = $file->store('documents/estimates', 'public');
            // Crear registro en la tabla 'documents' mediante la relación
            $document = $estimate->documents()->create([
                'name'      => $file->getClientOriginalName(), // Nombre original ej: Presupuesto.pdf
                'path'      => $path,
                'mime_type' => $file->getClientMimeType(),     // Ej: application/pdf
                'size'      => $file->getSize(),             // Tamaño en bytes
            ]);
            $savedDocuments[] = $document;
        }
    }
    // 5. Cargar relación actualizada y responder
    $estimate->load('documents');
    return response()->json([
        'success'   => true,
        'message'   => 'Documentos añadidos exitosamente',
        'estimate'  => $estimate,
        'documents' => $savedDocuments
    ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estimate = FollowUp::find($id);

        if (!$estimate) {
            return response()->json(['message' => 'Estimate not found'], 404);
        }

        $estimate->update($request->all());

        return response()->json(['estimate' => $estimate, 'message' => 'Estimate updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyDocuments(string $id)
    {
        $document = \App\Models\Documents::find($id);

        if (!$document) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        
        // Eliminar la imagen del almacenamiento
        Storage::disk('public')->delete($document->path);

        // Eliminar el registro de la base de datos
        $document->delete();


        return response()->json(['message' => 'Document deleted successfully'], 200);
    }

    public function startProyect(string $id)
    {
        $estimate = FollowUp::find($id);

        if (!$estimate) {
            return response()->json(['message' => 'Estimate not found'], 404);
        }

        $estimate->state = '2'; // Cambiar el estado a "En proceso"
        $estimate->start_date = now();
        $estimate->save();

        return response()->json(['estimate' => $estimate, 'message' => 'Project started successfully'], 200);

    }

    public function finishProyect(string $id)
    {
        $estimate = FollowUp::find($id);

        if (!$estimate) {
            return response()->json(['message' => 'Estimate not found'], 404);
        }

        $estimate->state = '3'; // Cambiar el estado a "Finalizado"
        $estimate->finish_date = now();
        $estimate->save();

        return response()->json(['estimate' => $estimate, 'message' => 'Project finished successfully'], 200);

    }
}
