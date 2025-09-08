<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Personal;

class PersonalSeeder extends Seeder
{
    /**
     * Ejecuta el sembrado de datos.
     *
     * @return void
     */
    public function run()
    {
        // Crear un solo registro con valores personalizados
        Personal::create([
            'username' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('admin'), // Encriptar la contraseña
            'cedula' => '9999999',
            'nombre' => 'Super',
            'apellido' => 'Usuario',
        ])->assignRole("admin");
    }
}
