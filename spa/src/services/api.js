const apiBaseUrl = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000';

export async function getEvents() {
  const response = await fetch(`${apiBaseUrl}/api/events`, {
    headers: { Accept: 'application/json' }
  });

  const payload = await response.json().catch(() => null);

  if (!response.ok) {
    throw new Error(payload?.message || 'Error al cargar los eventos.');
  }

  return Array.isArray(payload) ? payload : (payload?.data ?? []);
}

export async function saveEvent(eventData, eventId = null) {
  const url = eventId
    ? `${apiBaseUrl}/api/events/${eventId}`
    : `${apiBaseUrl}/api/events`;
  const method = eventId ? 'PUT' : 'POST';

  const response = await fetch(url, {
    method,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(eventData)
  });

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    const err = new Error(payload.message || 'Error al guardar el evento.');
    err.status = response.status;
    err.fieldErrors = payload.errors && typeof payload.errors === 'object' ? payload.errors : {};
    err.errors = err.fieldErrors;
    throw err;
  }

  return payload.data ?? payload;
}

export async function deleteEvent(eventId) {
  const response = await fetch(`${apiBaseUrl}/api/events/${eventId}`, {
    method: 'DELETE',
    headers: { Accept: 'application/json' }
  });

  if (!response.ok) {
    const payload = await response.json().catch(() => ({}));
    throw new Error(payload.message || 'Error al eliminar el evento.');
  }
}
