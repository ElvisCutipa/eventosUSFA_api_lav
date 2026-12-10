# EventosUSFAapi

API REST en **Laravel 13** con **SQLite** y SPA en **Vue 3 + Vite** (`spa/`) para gestionar eventos (`Event`).

- **Base URL local (`php artisan serve`):** `http://127.0.0.1:8000/api`
- **SPA local (`npm run dev` en `spa/`):** `http://localhost:5173`

## Endpoints (`/api/events`)

| Método | URL | Ejemplo de entrada (JSON) | Status esperado |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/events` | — | `200` |
| `GET` | `/api/events/{event}` | — | `200` / `404` |
| `POST` | `/api/events` | `{"title":"Feria Tecnológica USFA","description":"Presentación de proyectos","category":"Tecnología","event_date":"2026-12-15","location":"Auditorio USFA","capacity":100}` | `201` / `422` |
| `PUT` / `PATCH` | `/api/events/{event}` | `{"title":"Feria Tecnológica Actualizada","description":"Nueva descripción","category":"Tecnología","event_date":"2026-12-20","location":"Auditorio USFA","capacity":120}` | `200` / `404` / `422` |
| `DELETE` | `/api/events/{event}` | — | `200` / `404` |

### Detalle de operaciones

#### Listar eventos
- **Método / URL:** `GET http://127.0.0.1:8000/api/events`
- **Status esperado:** `200`

#### Ver detalle de un evento
- **Método / URL:** `GET http://127.0.0.1:8000/api/events/{id}`
- **Status esperado:** `200` | `404` si no existe

#### Crear evento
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
