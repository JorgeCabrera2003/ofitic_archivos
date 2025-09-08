<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Personal;
use Illuminate\Support\Facades\DB;


class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user(); // Obtiene el usuario autenticado
        $personal = Personal::select(
            'personals.*',
        )->where('cedula', $user->cedula)
            ->first();

        return view('profile.index', compact('personal'));
    }

    public function edit()
    {

        $personal = auth()->user();

        return view('profile.edit', compact('personal'));
    }

    public function update(Request $request)
    {

        $personal = auth()->user();

        $request->validate([
            'telefono' => 'nullable|string|max:15',
            'contacto_emergencia' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:personals,email,' . $personal->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'username' => 'required|string|max:255|unique:personals,username,' . $personal->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            // Mensajes para teléfono
            'telefono.string' => 'El número debe ser un texto válido.',
            'telefono.max' => 'El número no debe exceder los 15 caracteres.',

            // Mensajes para contacto_emergencia
            'contacto_emergencia.string' => 'El número debe ser un texto válido.',
            'contacto_emergencia.max' => 'El número no debe exceder los 15 caracteres.',

            // Mensajes para email
            'email.email' => 'El email debe tener un formato válido (ejemplo@dominio.com).',
            'email.unique' => 'Este correo electrónico ya está registrado en el sistema.',

            // Mensajes para photo
            'photo.image' => 'El archivo debe ser una imagen válida.',
            'photo.mimes' => 'Solo se permiten imágenes en formato JPG, JPEG o PNG.',
            'photo.max' => 'La imagen no puede pesar más de 2MB.',

            // Mensajes para username
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.string' => 'El nombre de usuario debe ser texto válido.',
            'username.max' => 'El nombre de usuario no puede exceder los 255 caracteres.',
            'username.unique' => 'Este nombre de usuario ya está en uso, por favor elija otro.',

            // Mensajes para password
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden, verifique nuevamente.',
        ]);

        // Manejo de la foto
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            // Generar un nombre personalizado con la cédula
            $filename = $request->cedula . '.' . $file->getClientOriginalExtension();

            // Eliminar la foto anterior si existe
            if ($personal->photo && Storage::exists('public/photos/' . $personal->photo)) {
                Storage::delete('public/photos/' . $personal->photo);
            }

            // Guardar la nueva foto con el nombre personalizado
            $photoPath = $file->storeAs('photos', $filename, 'public');
        } else {
            // Mantener la foto anterior si no se sube una nueva
            $photoPath = $personal->photo;
        }

        $personal->update([
            'username' => $request->username,
            'telefono' => $request->telefono,
            'contacto_emergencia' => $request->contacto_emergencia,
            'email' => $request->email,
            'photo' => $photoPath,
        ]);

        if ($request->filled('password')) {
            $personal->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->route('profile.index')->with('success', 'Perfil actualizado exitosamente.');
    }
}
