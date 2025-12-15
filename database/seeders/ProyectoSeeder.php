<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProyectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('proyectos')->insert([
            [
                'name' => 'Sistema de Gestión de Tareas',
                'descripcion' => 'Aplicación para administrar tareas diarias y asignar responsables.',
                'fecha_inicio' => Carbon::now()->subDays(30)->format('Y-m-d'),
                'estado' => 'En progreso',
                'responsable' => 'Juan Pérez',
                'monto' => 150000.00,
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Plataforma E-learning',
                'descripcion' => 'Proyecto para cursos en línea con seguimiento de progreso y evaluaciones.',
                'fecha_inicio' => Carbon::now()->subDays(45)->format('Y-m-d'),
                'estado' => 'Finalizado',
                'responsable' => 'Ana Gómez',
                'monto' => 250000.00,
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'name' => 'Sistema de Inventario',
                'descripcion' => 'Aplicación para el control de stock y movimientos de productos.',
                'fecha_inicio' => Carbon::now()->subDays(60)->format('Y-m-d'),
                'estado' => 'En progreso',
                'responsable' => 'Carlos Ruiz',
                'monto' => 100000.00,
                'created_at' => Carbon::now()->subDays(20),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
