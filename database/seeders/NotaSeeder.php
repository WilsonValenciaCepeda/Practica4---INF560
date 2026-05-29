<?php

namespace Database\Seeders;

use App\Models\Nota;
use Illuminate\Database\Seeder;

class NotaSeeder extends Seeder
{
    public function run(): void
    {
        $notas = [
            [
                'titulo' => 'Revisión de tareas',
                'contenido' => 'Completar las tareas del curso. Fecha límite: 22 de febrero.',
                'categoria' => 'Estudio',
                'fijado' => true,
            ],
            [
                'titulo' => 'Comprar materiales',
                'contenido' => 'Mouse inalámbrico, monitor externo y café para programar mejor.',
                'categoria' => 'Personal',
                'fijado' => false,
            ],
            [
                'titulo' => 'Reunión con el equipo',
                'contenido' => 'Revisar avances del proyecto final. Sala 301 a las 15:00 hrs.',
                'categoria' => 'Trabajo',
                'fijado' => true,
            ],
            [
                'titulo' => 'Idea para app móvil',
                'contenido' => 'Una app que organice tareas del hogar con recordatorios por voz.',
                'categoria' => 'Ideas',
                'fijado' => false,
            ],
            [
                'titulo' => 'Estudiar Eloquent ORM',
                'contenido' => 'Repasar relaciones, mutadores y accesores en Laravel 11.',
                'categoria' => 'Estudio',
                'fijado' => false,
            ],
            [
                'titulo' => 'Pagar servicios',
                'contenido' => 'Luz, agua e internet. Vencen el 5 de junio.',
                'categoria' => 'Personal',
                'fijado' => true,
            ],
            [
                'titulo' => 'Prototipo de interfaz',
                'contenido' => 'Diseñar wireframes para el dashboard del cliente.',
                'categoria' => 'Trabajo',
                'fijado' => false,
            ],
            [
                'titulo' => 'Blog personal',
                'contenido' => 'Crear un blog sobre desarrollo web usando Laravel y Tailwind.',
                'categoria' => 'Ideas',
                'fijado' => false,
            ],
            [
                'titulo' => 'Preparar presentación',
                'contenido' => 'Slides sobre buenas prácticas en bases de datos relacionales.',
                'categoria' => 'Estudio',
                'fijado' => false,
            ],
            [
                'titulo' => 'Ejercicio semanal',
                'contenido' => 'Salir a correr 30 minutos, lunes, miércoles y viernes.',
                'categoria' => 'Personal',
                'fijado' => false,
            ],
        ];

        foreach ($notas as $nota) {
            Nota::create($nota);
        }
    }
}