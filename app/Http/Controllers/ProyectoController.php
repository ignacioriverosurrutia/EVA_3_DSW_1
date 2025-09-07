<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;    
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProyectoController extends Controller
{
    // Listar todos los proyectos
    public function index(): JsonResponse
    {
        $proyectos = Proyecto::all();

        return response()->json([ 
            'status' => 'success',
            'data'   => $proyectos
        ], 200); // 200 OK
    }

    // Crear un nuevo proyecto
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'monto' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $data['created_by'] = auth()->id();
        $proyecto = Proyecto::create($data);

        return response()->json([
            'status' => 'success',
            'data'   => $proyecto
        ], 201);
    }

    // Mostrar un proyecto por su ID
    public function show($id): JsonResponse
    {
        $proyecto = Proyecto::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $proyecto,
        ], 200);
    }

    

    // Actualizar un proyecto
    public function update(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'monto' => 'required|numeric'
        ]);

        $proyecto = Proyecto::findOrFail($id);
        $proyecto->update($data);
        return response()->json([
            'status' => 'success',
            'data'   => $proyecto,
        ], 200);
    }

    // Eliminar un proyecto
    public function destroy($id): Response
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->delete();
        return response()->noContent(); // 204 No Content
    }

    // Obtener el valor de la UF desde la API pública
    public function mostrarUF(): JsonResponse
    {
        try {
            // Llama a la API pública de la UF
            $res = Http::timeout(8)->retry(2, 200)->get('https://mindicador.cl/api/uf');

            if ($res->failed()) {
                return response()->json(['message' => 'No se pudo obtener la UF'], 502);
            }

            $json  = $res->json();
            $valor = data_get($json, 'serie.0.valor');
            $fecha = data_get($json, 'serie.0.fecha');

            return response()->json([
                'uf'    => $valor,
                'fecha' => $fecha,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Error al consultar la UF'], 500);
        }
    }
}
