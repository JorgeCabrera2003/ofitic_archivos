<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Personal; // tu modelo de usuarios
use Spatie\Permission\Models\Role;

class ModelHasRoleSeeder extends Seeder
{
    public function run()
    {
        // Crear roles si no existen
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Asignar rol al primer usuario (id=1)
        $personal = Personal::find(1);
        if ($personal) {
            $personal->assignRole($adminRole);
        }

        // Si quieres asignar más
        $editor = Personal::find(2);
        if ($editor) {
            $editor->assignRole($editorRole);
        }

        $usuario = Personal::find(3);
        if ($usuario) {
            $usuario->assignRole($userRole);
        }
    }
}
