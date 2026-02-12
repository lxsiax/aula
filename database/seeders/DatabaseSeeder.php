<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Usuarios con created_at variados
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'fecha_nacimiento' => '2008-02-09',
            'created_at' => Carbon::now()->subMonths(3),
            'updated_at' => Carbon::now()->subMonths(3)
        ]);

        User::factory()->create([
            'name' => 'lucia',
            'email' => 'lucia@lucia.com',
            'password' => Hash::make('lucia'),
            'fecha_nacimiento' => '2005-06-19',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        User::factory()->create([
            'name' => 'pedro',
            'email' => 'pedro@pedro.com',
            'password' => Hash::make('pedro'),
            'fecha_nacimiento' => '2006-04-12',
            'created_at' => Carbon::now()->subMonths(1),
            'updated_at' => Carbon::now()->subMonths(1)
        ]);

        User::factory()->create([
            'name' => 'maria',
            'email' => 'maria@maria.com',
            'password' => Hash::make('maria'),
            'fecha_nacimiento' => '2007-11-03',
            'created_at' => Carbon::now()->subWeeks(2),
            'updated_at' => Carbon::now()->subWeeks(2)
        ]);

        User::factory()->create([
            'name' => 'jose',
            'email' => 'jose@jose.com',
            'password' => Hash::make('jose'),
            'fecha_nacimiento' => '2005-09-21',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1)
        ]);

        DB::table('aulas')->insert([
            [
                'nombre' => 'Aula P1',
                'capacidad' => 20,
                'fecha_inicio' => '2026-01-15',
                'fecha_fin' => '2026-06-20'
            ],
            [
                'nombre' => 'Aula P2',
                'capacidad' => 25,
                'fecha_inicio' => '2026-02-01',
                'fecha_fin' => '2026-07-15'
            ],
            [
                'nombre' => 'Aula P3',
                'capacidad' => 30,
                'fecha_inicio' => '2026-03-05',
                'fecha_fin' => '2026-08-10'
            ],
            [
                'nombre' => 'Aula P4',
                'capacidad' => 15,
                'fecha_inicio' => '2026-01-20',
                'fecha_fin' => '2026-05-30'
            ],
            [
                'nombre' => 'Aula P5',
                'capacidad' => 18,
                'fecha_inicio' => '2026-02-10',
                'fecha_fin' => '2026-06-25'
            ],
            [
                'nombre' => 'Aula P6',
                'capacidad' => 22,
                'fecha_inicio' => '2026-03-01',
                'fecha_fin' => '2026-07-05'
            ],
        ]);



    }
}
