<script setup>
defineProps({
  event: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <article class="event-card">
    <h2>{{ event.title }}</h2>
    <p v-if="event.description">{{ event.description }}</p>
    <p v-if="event.category"><strong>Categoría:</strong> {{ event.category }}</p>
    <p v-if="event.event_date"><strong>Fecha:</strong> {{ event.event_date }}</p>
    <p v-if="event.location"><strong>Lugar:</strong> {{ event.location }}</p>
    <p v-if="event.capacity !== null && event.capacity !== undefined">
      <strong>Capacidad:</strong> {{ event.capacity }}
    </p>
  </article>
</template>