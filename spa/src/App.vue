<script setup>
import { onMounted, ref } from 'vue';
import EventCard from './components/EventCard.vue';
import { getEvents } from './services/api.js';

const events = ref([]);
const loading = ref(true);
const error = ref('');

async function fetchEvents() {
  loading.value = true;
  error.value = '';

  try {
    events.value = await getEvents();
  } catch (err) {
    error.value = err instanceof Error ? err.message : 'No se pudo conectar con la API de eventos.';
  } finally {
    loading.value = false;
  }
}

onMounted(fetchEvents);
</script>

<template>
  <main>
    <h1>Eventos USFA</h1>

    <p v-if="loading" role="status">Cargando eventos...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="events.length === 0">No hay eventos registrados.</p>

    <ul v-else>
      <li v-for="event in events" :key="event.id">
        <EventCard :event="event" />
      </li>
    </ul>
  </main>
</template>