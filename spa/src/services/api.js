const rawBaseUrl = (
  import.meta.env.VITE_API_BASE_URL ??
  import.meta.env.VITE_API_URL ??
  'https://eventosusfa-api-q28f.onrender.com'
).replace(/\/+$/, '');

const apiBaseUrl = rawBaseUrl.endsWith('/api') ? rawBaseUrl.slice(0, -4) : rawBaseUrl;

export async function getEvents() {
  const response = await fetch(`${apiBaseUrl}/api/events`, {
    headers: {
      Accept: 'application/json',
    },
  });

  if (!response.ok) {
    throw new Error(`Error al obtener eventos (HTTP ${response.status})`);
  }

  const payload = await response.json();

  if (Array.isArray(payload)) {
    return payload;
  }

  return Array.isArray(payload.data) ? payload.data : [];
}

export async function saveEvent(eventData) {
  const isEditing = Number.isInteger(eventData.id) || (typeof eventData.id === 'number' && eventData.id > 0);
  const url = isEditing ? `${apiBaseUrl}/api/events/${eventData.id}` : `${apiBaseUrl}/api/events`;
  const method = isEditing ? 'PUT' : 'POST';

  const body = {
    title: String(eventData.title ?? '').trim(),
    description: String(eventData.description ?? '').trim(),
    category: String(eventData.category ?? '').trim(),
    event_date: eventData.event_date ?? '',
    location: String(eventData.location ?? '').trim(),
    capacity:
      eventData.capacity === '' || eventData.capacity === null || eventData.capacity === undefined
        ? null
        : Number(eventData.capacity),
  };

  const response = await fetch(url, {
    method,
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: JSON.stringify(body),
  });

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    const err = new Error(payload.message || `Error al guardar el evento (HTTP ${response.status})`);
    err.status = response.status;
    err.fieldErrors = payload.errors && typeof payload.errors === 'object' ? payload.errors : {};
    throw err;
  }

  return payload.data ?? payload;
}

export async function deleteEvent(eventId) {
  const response = await fetch(`${apiBaseUrl}/api/events/${eventId}`, {
    method: 'DELETE',
    headers: {
      Accept: 'application/json',
    },
  });

  if (!response.ok) {
    const payload = await response.json().catch(() => ({}));
    throw new Error(payload.message || `Error al eliminar el evento (HTTP ${response.status})`);
  }

  return response.json().catch(() => ({}));
}