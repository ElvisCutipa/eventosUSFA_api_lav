<script setup>
defineProps({
  event: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['edit']);
</script>

<template>
  <article class="event-card">
    <div>
      <div class="event-card__top">
        <span class="event-card__badge">{{ event.category || 'General' }}</span>
        <span v-if="event.capacity !== null && event.capacity !== undefined" class="event-card__capacity">
          Cupo: {{ event.capacity }}
        </span>
      </div>

      <h2 class="event-card__title">{{ event.title }}</h2>
      <p v-if="event.description" class="event-card__desc">{{ event.description }}</p>
    </div>

    <div>
      <dl class="event-card__meta">
        <div v-if="event.event_date">
          <dt>Fecha</dt>
          <dd>{{ event.event_date }}</dd>
        </div>
        <div v-if="event.location">
          <dt>Lugar</dt>
          <dd>{{ event.location }}</dd>
        </div>
      </dl>

      <div class="event-card__footer">
        <button type="button" class="btn-edit" @click="emit('edit', event)">
          Editar
        </button>
      </div>
    </div>
  </article>
</template>