<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    /**
     * Muestra el formulario de creación de un nuevo Job.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Almacena un nuevo Job en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'ubicacion_fisica' => 'required|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'salario' => 'nullable|numeric|min:0',
        ], [
            'ubicacion_fisica.required' => 'La ubicación física es obligatoria.',
            'ubicacion_fisica.string' => 'La ubicación física debe ser un texto.',
            'ubicacion_fisica.max' => 'La ubicación física no debe exceder 255 caracteres.',
            'titulo.string' => 'El título debe ser un texto.',
            'titulo.max' => 'El título no debe exceder 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser un texto.',
            'salario.numeric' => 'El salario debe ser un número.',
            'salario.min' => 'El salario no puede ser negativo.',
        ]);

        // Crear un nuevo Job
        Job::create($validatedData);

        // Redirigir con un mensaje de éxito
        return redirect()->route('jobs.create')->with('success', 'Job creado exitosamente.');
    }
}
