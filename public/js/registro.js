document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("form-registro");

  const campoNombre = document.getElementById("nombre completo");
  const campoCorreo = document.getElementById("correo");
  const campoRol = document.getElementById("rol");
  const campoPassword = document.getElementById("password");
  const campoPassword2 = document.getElementById("password2");

  const errorNombre = document.getElementById("error-nombre");
  const errorCorreo = document.getElementById("error-correo");
  const errorRol = document.getElementById("error-rol");
  const errorPassword = document.getElementById("error-password");
  const errorPassword2 = document.getElementById("error-password2");

  const mensajeExito = document.getElementById("mensaje-exito");

  const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const regexPassword = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/;

  // Límites de caracteres
  const MAX_NOMBRE = 50;
  const MAX_CORREO = 100;
  const MIN_PASSWORD = 8;
  const MAX_PASSWORD = 20;

  form.addEventListener("submit", function (evento) {
    evento.preventDefault();

    let formularioValido = true;

    if (campoNombre.value.trim().length < 3) {
      errorNombre.textContent = "Escribe tu nombre completo.";
      formularioValido = false;
    } else if (campoNombre.value.trim().length > MAX_NOMBRE) {
      errorNombre.textContent = "El nombre no puede tener más de " + MAX_NOMBRE + " caracteres.";
      formularioValido = false;
    } else {
      errorNombre.textContent = "";
    }

    if (!regexCorreo.test(campoCorreo.value.trim())) {
      errorCorreo.textContent = "Escribe un correo válido.";
      formularioValido = false;
    } else if (campoCorreo.value.trim().length > MAX_CORREO) {
      errorCorreo.textContent = "El correo no puede tener más de " + MAX_CORREO + " caracteres.";
      formularioValido = false;
    } else {
      errorCorreo.textContent = "";
    }

    if (campoRol.value === "") {
      errorRol.textContent = "Selecciona un tipo de usuario.";
      formularioValido = false;
    } else {
      errorRol.textContent = "";
    }

    if (campoPassword.value.length < MIN_PASSWORD) {
      errorPassword.textContent = "La contraseña debe tener mínimo " + MIN_PASSWORD + " caracteres.";
      formularioValido = false;
    } else if (campoPassword.value.length > MAX_PASSWORD) {
      errorPassword.textContent = "La contraseña no puede tener más de " + MAX_PASSWORD + " caracteres.";
      formularioValido = false;
    } else if (!regexPassword.test(campoPassword.value)) {
      errorPassword.textContent = "Debe incluir al menos una mayúscula, una minúscula, un número y un carácter especial.";
      formularioValido = false;
    } else {
      errorPassword.textContent = "";
    }

    if (campoPassword2.value !== campoPassword.value || campoPassword2.value === "") {
      errorPassword2.textContent = "Las contraseñas no coinciden.";
      formularioValido = false;
    } else {
      errorPassword2.textContent = "";
    }

    if (formularioValido) {
      mensajeExito.textContent = "¡Cuenta creada correctamente! Redirigiendo al inicio de sesión...";
      setTimeout(function () {
        window.location.href = "login.html";
      }, 1500);
    } else {
      mensajeExito.textContent = "";
    }
  });

});
