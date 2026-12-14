<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Jornada de Ingeniería y Sistemas USFA',
                'description' => 'Exposición de proyectos de desarrollo web, redes y automatización.',
                'category' => 'Académico',
                'event_date' => '2026-12-16',
                'location' => 'Auditorio Central USFA · La Paz',
                'capacity' => 120,
            ],
            [
                'title' => 'Taller Práctico de APIs REST y Vue SPA',
                'description' => 'Sesión guiada sobre consumo de endpoints JSON, validaciones y estados de interfaz.',
                'category' => 'Tecnología',
                'event_date' => '2026-12-18',
                'location' => 'Laboratorio de Cómputo 2',
                'capacity' => 45,
            ],
            [
                'title' => 'Feria de Innovación Estudiantil',
                'description' => 'Presentación de prototipos IoT, software y soluciones aplicadas.',
                'category' => 'Innovación',
                'event_date' => '2026-12-21',
                'location' => 'Patio Principal USFA',
                'capacity' => 200,
            ],
        ];

        foreach ($events as $item) {
            Event::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}