/**
 * Inicializa la validación vanilla cuando Vue ya ha montado el formulario.
 * La referencia recibida delimita todas las búsquedas al propio componente.
 */
export function iniciarReserva(formulario) {
  const recogida = formulario.querySelector('#recogida')
  const devolucion = formulario.querySelector('#devolucion')
  const error = formulario.querySelector('#error-devolucion')
  const resultado = formulario.querySelector('#resultado')

  function validarFechas() {
    const inicio = recogida.valueAsNumber
    const fin = devolucion.valueAsNumber
    const desordenadas =
      Number.isFinite(inicio) && Number.isFinite(fin) && fin <= inicio
    const mensaje = desordenadas
      ? 'Elige una fecha de devolución posterior a la de recogida.'
      : ''

    devolucion.setCustomValidity(mensaje)
    devolucion.setAttribute('aria-invalid', String(Boolean(mensaje)))
    error.textContent = mensaje
  }

  function actualizarFechas() {
    resultado.textContent = ''
    validarFechas()
  }

  // input permite corregir el aviso al editar cualquiera de las dos fechas.
  recogida.addEventListener('input', actualizarFechas)
  devolucion.addEventListener('input', actualizarFechas)
  validarFechas()

  formulario.addEventListener('submit', (evento) => {
    evento.preventDefault()
    validarFechas()

    // reportValidity muestra el error HTML o la regla personalizada si existe.
    if (!formulario.reportValidity()) return

    const datos = new FormData(formulario)
    const desde = datos.get('recogida')
    const hasta = datos.get('devolucion')
    resultado.textContent = `Fechas válidas: del ${desde} al ${hasta}.`
  })
}
