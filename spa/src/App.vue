<script setup>
import { computed, onMounted, ref } from 'vue';
import EventCard from './components/EventCard.vue';
import EventForm from './components/EventForm.vue';
import { getEvents } from './services/api.js';

const activeTab = ref('events'); // 'events' | 'create' | 'model'
const events = ref([]);
const editingEvent = ref(null);
const loading = ref(true);
const error = ref('');
const selectedCategory = ref('Todas');
const feedbackMessage = ref('');

function normalizeCategory(value) {
  return String(value ?? '')
    .trim()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase();
}

const categories = computed(() => {
  const seen = new Map();
  for (const item of events.value) {
    const raw = String(item.category ?? '').trim();
    if (!raw) continue;
    const key = normalizeCategory(raw);
    if (!seen.has(key)) {
      seen.set(key, raw);
    }
  }
  return ['Todas', ...Array.from(seen.values())];
});

const filteredEvents = computed(() => {
  if (selectedCategory.value === 'Todas') {
    return events.value;
  }
  const target = normalizeCategory(selectedCategory.value);
  return events.value.filter((item) => normalizeCategory(item.category) === target);
});

const merEntities = [
  { name: 'USUARIO', role: 'Cuenta, correo, contraseña, teléfono y fecha de registro' },
  { name: 'ROL', role: 'Permisos y descripción de rol (1:N con usuarios)' },
  { name: 'CATEGORIAS', role: 'Clasificación de eventos y propuestas' },
  { name: 'EVENTO', role: 'Recurso principal actual: título, descripción, categoría, fecha, lugar y capacidad' },
  { name: 'PROPUESTA', role: 'Sugerencias de eventos vinculadas a usuario y categoría' },
  { name: 'ORGANIZADOR', role: 'Entidad o responsable asociado al evento' },
  { name: 'UBICACION / LUGAR', role: 'Nombre, dirección, edificio y referencia del espacio' },
  { name: 'PARTICIPACION', role: 'Inscripción de usuarios en eventos y fecha de registro' },
  { name: 'NOTIFICACION', role: 'Avisos y mensajes enviados a usuarios' },
];

async function loadEvents() {
  loading.value = true;
  error.value = '';

  try {
    events.value = await getEvents();
  } catch (err) {
    error.value = err instanceof Error ? err.message : 'No se pudo conectar con el servidor de eventos.';
  } finally {
    loading.value = false;
  }
}

function openCreateTab() {
  editingEvent.value = null;
  activeTab.value = 'create';
}

function startEditing(eventItem) {
  editingEvent.value = { ...eventItem };
  activeTab.value = 'create';
}

function cancelForm() {
  editingEvent.value = null;
  activeTab.value = 'events';
}

async function handleSaved({ isEdit }) {
  feedbackMessage.value = isEdit
    ? 'Evento actualizado en SQLite correctamente.'
    : 'Evento registrado en SQLite correctamente.';
  editingEvent.value = null;
  selectedCategory.value = 'Todas';
  await loadEvents();
  activeTab.value = 'events';
}

onMounted(loadEvents);
</script>

<template>
  <div class="page">
    <header class="hero">
      <div class="hero__inner">
        <div class="hero__topbar">
          <span class="hero__eyebrow">Universidad Privada San Francisco de Asís · La Paz</span>

          <nav class="nav-tabs" aria-label="Secciones de la aplicación">
            <button
              type="button"
              class="nav-tab"
              :class="{ 'nav-tab--active': activeTab === 'events' }"
              @click="activeTab = 'events'"
            >
              Eventos
            </button>
            <button
              type="button"
              class="nav-tab"
              :class="{ 'nav-tab--active': activeTab === 'create' }"
              @click="openCreateTab"
            >
              {{ editingEvent ? 'Editando evento' : '+ Nuevo evento' }}
            </button>
            <button
              type="button"
              class="nav-tab"
              :class="{ 'nav-tab--active': activeTab === 'model' }"
              @click="activeTab = 'model'"
            >
              Modelo BD (MER)
            </button>
          </nav>
        </div>

        <h1>Eventos USFA</h1>
        <p class="hero__subtitle">
          Agenda académica, talleres tecnológicos y actividades institucionales conectadas a Laravel + SQLite.
        </p>

        <div class="hero__actions">
          <button type="button" class="btn-refresh" :disabled="loading" @click="loadEvents">
            {{ loading ? 'Actualizando...' : 'Actualizar eventos' }}
          </button>
          <span v-if="!loading && !error" class="hero__count">
            {{ events.length }} {{ events.length === 1 ? 'evento disponible' : 'eventos disponibles' }}
          </span>
        </div>
      </div>
    </header>

    <main class="container">
      <div v-if="feedbackMessage" class="state-box state-box--success view-fade" role="status">
        <strong>{{ feedbackMessage }}</strong>
      </div>

      <section v-if="activeTab === 'events'" class="view-fade">
        <div v-if="!loading && !error && events.length > 0" class="filter-bar">
          <button
            v-for="cat in categories"
            :key="cat"
            type="button"
            class="filter-chip"
            :class="{ 'filter-chip--active': selectedCategory === cat }"
            @click="selectedCategory = cat"
          >
            {{ cat }}
          </button>
        </div>

        <div v-if="loading" class="state-box state-box--loading" role="status">
          Cargando eventos desde la API...
        </div>

        <div v-else-if="error" class="state-box state-box--error" role="alert">
          <strong>No se pudieron cargar los eventos</strong>
          <p>{{ error }}</p>
        </div>

        <div v-else-if="filteredEvents.length === 0" class="state-box state-box--empty">
          <strong>No hay eventos registrados</strong>
          <p>Aún no se han publicado eventos en la base de datos o no hay coincidencias en este filtro.</p>
        </div>

        <ul v-else class="events-grid">
          <li v-for="event in filteredEvents" :key="event.id" class="events-grid__item">
            <EventCard :event="event" @edit="startEditing" />
          </li>
        </ul>
      </section>

      <section v-else-if="activeTab === 'create'" class="view-fade">
        <EventForm
          :key="editingEvent?.id ?? 'new-event'"
          :event="editingEvent"
          @saved="handleSaved"
          @cancel="cancelForm"
        />
      </section>

      <section v-else class="panel-card view-fade">
        <h2>Modelo Entidad-Relación (Eventos USFA)</h2>
        <p class="panel-subtitle">
          Estructura diseñada para el dominio completo junto con el CRUD activo de <code>events</code>.
        </p>

        <div class="mer-grid">
          <article v-for="entity in merEntities" :key="entity.name" class="mer-item">
            <h3>{{ entity.name }}</h3>
            <p>{{ entity.role }}</p>
          </article>
        </div>
      </section>
    </main>
  </div>
</template>