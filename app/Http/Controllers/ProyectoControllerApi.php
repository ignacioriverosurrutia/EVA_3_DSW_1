<?php
namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProyectoControllerApi extends Controller
{
    // Obtener todos los proyectos (GET)
    public function index(): JsonResponse
    {
        $proyectos = Proyecto::all();
        return response()->json($proyectos, 200);
    }

    // Obtener un proyecto por ID (GET)
    public function show(int $id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['error' => 'Proyecto no encontrado'], 404);
        }

        return response()->json($proyecto, 200);
    }

    // Crear un nuevo proyecto (POST)
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado' => 'required|string|max:50',
            'responsable' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
        ]);

        // Si estás usando autenticación, agrega el ID del usuario
        $validatedData['created_by'] = auth()->id() ?? null;

        $proyecto = Proyecto::create($validatedData);

        return response()->json($proyecto, 201);
    }

    // Actualizar un proyecto existente (PUT, patch)
    public function update(Request $request, int $id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['error' => 'Proyecto no encontrado'], 404);
        }

        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado' => 'required|string|max:50',
            'responsable' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
        ]);

        $proyecto->update($validatedData);

        return response()->json($proyecto, 200);
    }

    // Eliminar un proyecto (DELETE)
    public function destroy(int $id): Response
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['error' => 'Proyecto no encontrado'], 404);
        }

        $proyecto->delete();

        return response()->noContent(); // 204 No Content
    }
}
