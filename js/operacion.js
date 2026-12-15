document.addEventListener("DOMContentLoaded", () => {
  // 1. Referencias a los elementos del formulario
  const formulario = document.getElementById("form-registro-entrada");
  const inputPlaca = document.getElementById("placa");
  const selectTarifa = document.getElementById("id_tarifa");
  const inputCajon = document.getElementById("cajon");
  const inputFecha = document.getElementById("fecha_entrada");
  const inputHora = document.getElementById("hora_entrada");

  // Verificamos que estamos en la página que contiene el formulario
  if (!formulario) return;

  // 2. Función para establecer la fecha y hora actual del sistema
  function establecerFechaHoraActual() {
    const ahora = new Date();

    // Obtener fecha local en formato YYYY-MM-DD
    const anio = ahora.getFullYear();
    const mes = String(ahora.getMonth() + 1).padStart(2, "0");
    const dia = String(ahora.getDate()).padStart(2, "0");
    inputFecha.value = `${anio}-${mes}-${dia}`;

    // Obtener hora local en formato HH:MM
    const horas = String(ahora.getHours()).padStart(2, "0");
    const minutos = String(ahora.getMinutes()).padStart(2, "0");
    inputHora.value = `${horas}:${minutos}`;
  }

  // Cargar fecha y hora apenas abra la página
  establecerFechaHoraActual();

  // 3. Formateo automático en tiempo real (Mayúsculas y limpieza de caracteres)
  inputPlaca.addEventListener("input", (e) => {
    // Convierte a mayúsculas y elimina caracteres especiales que no sean letras, números o guiones
    e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9-]/g, "");
  });

  inputCajon.addEventListener("input", (e) => {
    // Convierte a mayúsculas y permite letras, números y guiones
    e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9-]/g, "");
  });

  // 4. Validación completa antes de enviar a informacion.php
  formulario.addEventListener("submit", (e) => {
    const placa = inputPlaca.value.trim();
    const tarifa = selectTarifa.value;
    const cajon = inputCajon.value.trim();
    const fecha = inputFecha.value;
    const hora = inputHora.value;

    // Expresiones regulares para validar formatos
    // Placa: entre 5 y 15 caracteres alfanuméricos o guiones
    const regexPlaca = /^[A-Z0-9-]{5,15}$/;
    // Cajón: por ejemplo A-01, B12, etc. (entre 2 y 10 caracteres)
    const regexCajon = /^[A-Z0-9-]{2,10}$/;

    // Validar Placa
    if (!regexPlaca.test(placa)) {
      e.preventDefault(); // Detiene el envío a PHP
      alert("Error: Ingresa una matrícula válida (mínimo 5 caracteres, solo letras, números y guiones. Ej. PFM-123-A).");
      inputPlaca.focus();
      return;
    }

    // Validar Categoría / Tarifa
    if (tarifa === "") {
      e.preventDefault();
      alert("Error: Por favor selecciona una categoría de vehículo.");
      selectTarifa.focus();
      return;
    }

    // Validar Cajón
    if (!regexCajon.test(cajon)) {
      e.preventDefault();
      alert("Error: Ingresa un número o código de cajón válido (Ej. A-01).");
      inputCajon.focus();
      return;
    }

    // Validar Fecha y Hora
    if (!fecha || !hora) {
      e.preventDefault();
      alert("Error: La fecha y la hora de entrada son obligatorias.");
      return;
    }

    // Obtener el texto y costo de la categoría seleccionada (usando tu atributo data-costo)
    const opcionSeleccionada = selectTarifa.options[selectTarifa.selectedIndex];
    const nombreCategoria = opcionSeleccionada.text;
    const costoHora = opcionSeleccionada.getAttribute("data-costo");

    // Confirmación final antes de guardar en la base de datos
    const confirmar = confirm(
      `¿Confirmar el registro de entrada?\n\n` +
      `• Placa: ${placa}\n` +
      `• Vehículo: ${nombreCategoria}\n` +
      `• Cajón: ${cajon}\n` +
      `• Entrada: ${fecha} a las ${hora} hrs`
    );

    if (!confirmar) {
      e.preventDefault(); // Si el usuario cancela, no se envía el formulario
    }
  });

  // 5. Al presionar el botón "Limpiar", restaurar también la fecha y hora actuales
  formulario.addEventListener("reset", () => {
    // setTimeout espera un instante a que el navegador limpie los campos para volver a poner la hora
    setTimeout(() => {
      establecerFechaHoraActual();
      inputPlaca.focus();
    }, 10);
  });
});

