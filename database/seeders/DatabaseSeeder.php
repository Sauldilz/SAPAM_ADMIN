<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([RoleSeeder::class]);

        Caja::create([
            'nombre_caja' => 'ADMINISTRADOR',
            'ubicacion' => '----------------',
            'estado' => 'activo'
        ]);

        User::create([
            'name' => 'admin',
            'username' => 'ADMINISTRADOR',
            'email' => 'admin@sapam.com',
            'password' => Hash::make('12345678'),
            'id_caja' => 1
        ])->assignRole('ADMINISTRADOR');
    }
}
