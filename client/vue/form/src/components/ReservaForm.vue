<script setup>
import { onMounted, ref } from 'vue'
import { iniciarReserva } from '../reserva.js'

const formulario = ref(null)

// El formulario existe en el DOM cuando Vue termina de montar el componente.
onMounted(() => iniciarReserva(formulario.value))
</script>

<template>
  <form id="reserva" ref="formulario" method="post" class="booking-form">
    <div class="field-group">
      <label for="recogida">Fecha de recogida</label>
      <input id="recogida" name="recogida" type="date" required />
    </div>

    <div class="field-group">
      <label for="devolucion">Fecha de devolución</label>
      <input
        id="devolucion"
        name="devolucion"
        type="date"
        aria-describedby="error-devolucion"
        required
      />
      <p id="error-devolucion" class="field-error" aria-live="polite"></p>
    </div>

    <button type="submit">Comprobar reserva</button>
    <p id="resultado" class="form-result" role="status" aria-live="polite"></p>
  </form>
</template>
