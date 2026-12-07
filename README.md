## API REST · Events (`/api/events`)

Base URL local (`php artisan serve`): `[http://127.0.0.1:8000/api](http://127.0.0.1:8000/api)`

### Endpoints disponibles

| Método | URL | Ejemplo de entrada (JSON) | Status esperado |
|---|---|---|---|
| `GET` | `/api/events` | — | `200` |
| `GET` | `/api/events/{event}` | — | `200` / `404` |
| `POST` | `/api/events` | `{"title":"Feria Tecnologica USFA","description":"Presentacion de proyectos","category":"Tecnologia","event_date":"2026-12-15","location":"Auditorio USFA","capacity":100}` | `201` / `422` |
| `PUT` / `PATCH` | `/api/events/{event}` | `{"title":"Feria Tecnologica Actualizada","description":"Nueva descripcion","category":"Tecnologia","event_date":"2026-12-20","location":"Auditorio USFA","capacity":120}` | `200` / `404` / `422` |
| `DELETE` | `/api/events/{event}` | — | `200` / `404` |

### Verificación en terminal

```bash
php artisan migrate:fresh --seed
php artisan route:list --path=api/events
php artisan test
```