const endpoint = 'http://127.0.0.1:8000/index.php';

export async function getEvents() {
  const response = await fetch(endpoint);
  if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
  }
  return response.json();
}

export async function saveEvent(eventData) {
  const editing = Number.isInteger(eventData.id);
  const url = editing ? `${endpoint}?id=${eventData.id}` : endpoint;
  const method = editing ? 'PUT' : 'POST';

  const response = await fetch(url, {
    method,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      title: eventData.title,
      date: eventData.date,
      location: eventData.location,
    }),
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    const err = new Error(data.message || `Error HTTP ${response.status}`);
    err.status = response.status;
    err.fields = data.errors || {};
    throw err;
  }

  return data;
}