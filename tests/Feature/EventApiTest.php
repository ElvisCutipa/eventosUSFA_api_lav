<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_events(): void
    {
        Event::factory()->count(2)->create();

        $this->getJson('/api/events')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_event(): void
    {
        $payload = [
            'title' => 'Feria Tecnologica USFA',
            'description' => 'Presentacion de proyectos de sistemas',
            'category' => 'Tecnologia',
            'event_date' => '2026-12-15',
            'location' => 'Auditorio USFA',
            'capacity' => 100,
        ];

        $this->postJson('/api/events', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.title', 'Feria Tecnologica USFA');

        $this->assertDatabaseHas('events', [
            'title' => 'Feria Tecnologica USFA',
            'category' => 'Tecnologia',
        ]);
    }

    public function test_store_validation_returns_422(): void
    {
        $this->postJson('/api/events', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description', 'category', 'event_date', 'location']);
    }

    public function test_show_missing_event_returns_404(): void
    {
        $this->getJson('/api/events/999999')
            ->assertStatus(404);
    }

    public function test_can_update_event_and_database_changes(): void
    {
        $event = Event::factory()->create([
            'title' => 'Evento Inicial',
            'description' => 'Descripcion inicial',
            'category' => 'Academico',
            'event_date' => '2026-12-10',
            'location' => 'Aula 201',
            'capacity' => 50,
        ]);

        $payload = [
            'title' => 'Evento Actualizado',
            'description' => 'Descripcion actualizada',
            'category' => 'Tecnologia',
            'event_date' => '2026-12-20',
            'location' => 'Auditorio USFA',
            'capacity' => 120,
        ];

        $this->putJson("/api/events/{$event->id}", $payload)
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Evento Actualizado');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Evento Actualizado',
            'category' => 'Tecnologia',
        ]);
    }

    public function test_update_validation_returns_422(): void
    {
        $event = Event::factory()->create();

        $this->putJson("/api/events/{$event->id}", [
            'title' => '',
            'description' => '',
            'category' => '',
            'event_date' => 'fecha-invalida',
            'location' => '',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description', 'category', 'event_date', 'location']);
    }

    public function test_can_delete_event_and_database_changes(): void
    {
        $event = Event::factory()->create();

        $this->deleteJson("/api/events/{$event->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }

    public function test_delete_missing_event_returns_404(): void
    {
        $this->deleteJson('/api/events/999999')
            ->assertStatus(404);
    }
}