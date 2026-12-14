<script setup>
import { reactive, ref, watch } from 'vue';
import { saveEvent } from '../services/api.js';

const props = defineProps({
  event: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['saved', 'cancel']);

const saving = ref(false);
const generalError = ref('');
const fieldErrors = reactive({});

const form = reactive({
  title: '',
  description: '',
  category: 'Académico',
  event_date: '',
  location: '',
  capacity: 50,
});

function clearErrors() {
  generalError.value = '';
  for (const key of Object.keys(fieldErrors)) {
    delete fieldErrors[key];
  }
}

watch(
  () => props.event,
  (current) => {
    clearErrors();
    if (current) {
      form.title = current.title ?? '';
      form.description = current.description ?? '';
      form.category = current.category ?? 'Académico';
      form.event_date = current.event_date ?? '';
      form.location = current.location ?? '';
      form.capacity = current.capacity ?? 50;
    } else {
      form.title = '';
      form.description = '';
      form.category = 'Académico';
      form.event_date = '';
      form.location = '';
      form.capacity = 50;
    }
  },
  { immediate: true }
);

function getFieldError(name) {
  const list = fieldErrors[name];
  return Array.isArray(list) && list.length > 0 ? list[0] : '';
}

async function handleSubmit() {
  if (saving.value) return;
  clearErrors();
  saving.value = true;

  try {
    const payload = {
      ...(props.event?.id ? { id: props.event.id } : {}),
      title: form.title,
      description: form.description,
      category: form.category,
      event_date: form.event_date,
      location: form.location,
      capacity: form.capacity,
    };

    const saved = await saveEvent(payload);
    emit('saved', {
      saved,
      isEdit: Boolean(props.event?.id),
    });
  } catch (err) {
    generalError.value = err instanceof Error ? err.message : 'No se pudo guardar el evento.';
    if (err && err.fieldErrors) {
      Object.assign(fieldErrors, err.fieldErrors);
    }
  } finally {
    saving.value = false;
  }
}
</script>

<template>
  <div class="panel-card">
    <h2>{{ props.event?.id ? 'Editar evento' : 'Registrar nuevo evento' }}</h2>
    <p class="panel-subtitle">
      {{
        props.event?.id
          ? `Actualizando el registro #${props.event.id} en SQLite (PUT /api/events/${props.event.id}).`
          : 'Los datos se envían a POST /api/events y se guardan en SQLite.'
      }}
    </p>

    <div v-if="generalError" class="state-box state-box--error" role="alert">
      <strong>No se pudo guardar el evento</strong>
      <p>{{ generalError }}</p>
    </div>

    <form class="event-form" novalidate @submit.prevent="handleSubmit">
      <div class="form-grid">
        <label class="field field--full">
          <span>Título</span>
          <input
            v-model="form.title"
            type="text"
            placeholder="Ej. Hackathon USFA 2026"
            :aria-invalid="Boolean(getFieldError('title'))"
          />
          <small v-if="getFieldError('title')" class="field-error" role="alert">
            {{ getFieldError('title') }}
          </small>
        </label>

        <label class="field">
          <span>Categoría</span>
          <input
            v-model="form.category"
            type="text"
            placeholder="Académico, Tecnología..."
            :aria-invalid="Boolean(getFieldError('category'))"
          />
          <small v-if="getFieldError('category')" class="field-error" role="alert">
            {{ getFieldError('category') }}
          </small>
        </label>

        <label class="field">
          <span>Fecha del evento</span>
          <input
            v-model="form.event_date"
            type="date"
            :aria-invalid="Boolean(getFieldError('event_date'))"
          />
          <small v-if="getFieldError('event_date')" class="field-error" role="alert">
            {{ getFieldError('event_date') }}
          </small>
        </label>

        <label class="field">
          <span>Lugar</span>
          <input
            v-model="form.location"
            type="text"
            placeholder="Auditorio / Laboratorio"
            :aria-invalid="Boolean(getFieldError('location'))"
          />
          <small v-if="getFieldError('location')" class="field-error" role="alert">
            {{ getFieldError('location') }}
          </small>
        </label>

        <label class="field">
          <span>Capacidad</span>
          <input
            v-model="form.capacity"
            type="number"
            min="1"
            placeholder="50"
            :aria-invalid="Boolean(getFieldError('capacity'))"
          />
          <small v-if="getFieldError('capacity')" class="field-error" role="alert">
            {{ getFieldError('capacity') }}
          </small>
        </label>

        <label class="field field--full">
          <span>Descripción</span>
          <textarea
            v-model="form.description"
            rows="3"
            placeholder="Describe brevemente la actividad..."
            :aria-invalid="Boolean(getFieldError('description'))"
          ></textarea>
          <small v-if="getFieldError('description')" class="field-error" role="alert">
            {{ getFieldError('description') }}
          </small>
        </label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-refresh" :disabled="saving">
          {{ saving ? 'Guardando…' : props.event?.id ? 'Guardar cambios' : 'Guardar evento' }}
        </button>
        <button type="button" class="btn-ghost" :disabled="saving" @click="emit('cancel')">
          Cancelar edición
        </button>
      </div>
    </form>
  </div>
</template>
