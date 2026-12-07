<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;

class EventController extends Controller
{
    // Mostrar todos los eventos.
    public function index()
    {
        return EventResource::collection(
            Event::latest()->get()
        );
    }

    // Mostrar un evento específico.
    public function show(Event $event)
    {
        return new EventResource($event);
    }

    // Registrar un evento nuevo.
    public function store(StoreEventRequest $request)
    {
        $event = Event::create($request->validated());

        return (new EventResource($event))
            ->response()
            ->setStatusCode(201);
    }
}
