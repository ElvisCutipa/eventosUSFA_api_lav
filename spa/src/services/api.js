const apiBaseUrl = (import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000').replace(/\/+$/, '');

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