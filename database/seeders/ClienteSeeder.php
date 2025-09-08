<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente; // Asegúrate de importar el modelo Cliente
use Faker\Factory as Faker;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear una instancia de Faker para generar datos aleatorios
        $faker = Faker::create();

        // Crear 10 clientes falsos
        foreach (range(1, 10) as $index) {
            Cliente::create([
                'cedula' => $faker->unique()->numerify('########'), // Genera una cédula única de 10 dígitos
                'nombre' => $faker->firstName(), // Nombre aleatorio
                'apellido' => $faker->lastName(), // Apellido aleatorio
                'gender' => $faker->randomElement(['M', 'F', 'O']), // Género aleatorio
                'nac' => $faker->randomElement(['V','E']), // Género aleatorio
                'fecnac' => $faker->date(),
                'type' => $faker->randomElement([0,1]), // Tipo aleatorio (0 o 1)
                'nuevo' => $faker->randomElement([0,1]), // Nuevo aleatorio (0 o 1)
            ]);
        }
    }
}
