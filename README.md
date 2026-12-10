# EventosUSFAapi

API REST en Laravel 13 con SQLite y SPA en Vue 3 + Vite para gestionar eventos (`Event`).

## Endpoints (`/api/events`)

### Listar eventos
- **Método / URL:** `GET http://127.0.0.1:8000/api/events`
- **Status esperado:** `200`

### Ver detalle de un evento
- **Método / URL:** `GET http://127.0.0.1:8000/api/events/{id}`
- **Status esperado:** `200` | `404` si no existe

### Crear evento
- **Método / URL:** `POST http://127.0.0.1:8000/api/events`
- **Ejemplo de entrada (JSON):**
```json
{
  "title": "Feria de Tecnología USFA",
  "description": "Presentación de proyectos de ingeniería.",
  "category": "Académico",
  "event_date": "2026-12-15",
  "location": "Auditorio Central",
  "capacity": 120
}