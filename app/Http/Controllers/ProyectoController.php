<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

// Controlador para gestionar las operaciones CRUD de proyectos
class ProyectoController extends Controller
{
    // Listar todos los proyectos
    public function index()
    {
        $proyectos = Proyecto::all();
        
        // Si es petición AJAX/API, devolver JSON
        if (request()->expectsJson()) {
            return response()->json(['data' => $proyectos], 200);
        }
        
        return view('proyectos.index', compact('proyectos'));
    }

    // Mostrar formulario para crear proyecto
    public function create()
    {
        return view('proyectos.create'); // Retornar la vista de creación
    }

    // Guardar nuevo proyecto
    public function store(Request $request)
    {
        // Validar datos de entrada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'nullable|date',
            'estado' => 'nullable|string|max:50',
            'responsable' => 'nullable|string|max:255',
            'monto' => 'nullable|numeric|min:0',
        ]);
        
        $proyecto = Proyecto::create($validated);
        
        // Si es petición AJAX/API, devolver JSON
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Proyecto creado correctamente', 'data' => $proyecto], 201);
        }
        
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado correctamente');
    }

    // Mostrar un proyecto por su id
    public function show($id)
    {
        $proyecto = Proyecto::findOrFail($id); // Usar findOrFail para mejor manejo de errores
        
        // Si es petición AJAX/API, devolver JSON
        if (request()->expectsJson()) {
            return response()->json(['data' => $proyecto], 200);
        }
        
        return view('proyectos.show', compact('proyecto'));
    }

    // Mostrar formulario para editar proyecto
    public function edit($id)
    {
        $proyecto = Proyecto::findOrFail($id); // Usar findOrFail para mejor manejo de errores
        return view('proyectos.edit', compact('proyecto'));
    }

    // Actualizar proyecto por su id
    public function update(Request $request, $id)
    {
        $proyecto = Proyecto::findOrFail($id); // Usar findOrFail para mejor manejo de errores
        
        // Validar datos de entrada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'nullable|date',
            'estado' => 'nullable|string|max:50',
            'responsable' => 'nullable|string|max:255',
            'monto' => 'nullable|numeric|min:0',
        ]);
        
        $proyecto->update($validated);
        
        // Si es petición AJAX/API, devolver JSON
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Proyecto actualizado correctamente', 'data' => $proyecto], 200);
        }
        
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado correctamente');
    }

    // Eliminar proyecto por su id
    public function destroy($id)
    {
        $proyecto = Proyecto::findOrFail($id); // Usar findOrFail para mejor manejo de errores
        $proyecto->delete();
        
        // Si es petición AJAX/API, devolver JSON
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Proyecto eliminado correctamente'], 200);
        }
        
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente');
    }
}
