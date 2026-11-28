document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("form-login");
  const campoCorreo = document.getElementById("correo");
  const campoPassword = document.getElementById("password");

  const errorCorreo = document.getElementById("error-correo");
  const errorPassword = document.getElementById("error-password");
  const mensajeExito = document.getElementById("mensaje-exito");

  // Límites de caracteres (iguales a los del registro)
  const MAX_CORREO = 100;
  const MAX_PASSWORD = 20;

  // botón para mostrar u ocultar la contraseña
  const btnVer = document.getElementById("btn-ver-password");
  btnVer.addEventListener("click", function () {
    if (campoPassword.type === "password") {
      campoPassword.type = "text";
      btnVer.textContent = "Ocultar";
    } else {
      campoPassword.type = "password";
      btnVer.textContent = "Ver";
    }
  });

  form.addEventListener("submit", function (evento) {
    evento.preventDefault();

    let formularioValido = true;

    if (campoCorreo.value.trim() === "") {
      errorCorreo.textContent = "Escribe tu correo electrónico.";
      formularioValido = false;
    } else if (campoCorreo.value.trim().length > MAX_CORREO) {
      errorCorreo.textContent = "El correo no puede tener más de " + MAX_CORREO + " caracteres.";
      formularioValido = false;
    } else {
      errorCorreo.textContent = "";
    }

    if (campoPassword.value === "") {
      errorPassword.textContent = "Escribe tu contraseña.";
      formularioValido = false;
    } else if (campoPassword.value.length > MAX_PASSWORD) {
      errorPassword.textContent = "La contraseña no puede tener más de " + MAX_PASSWORD + " caracteres.";
      formularioValido = false;
    } else {
      errorPassword.textContent = "";
    }

    if (formularioValido) {
      mensajeExito.textContent = "Inicio de sesión correcto. Redirigiendo...";
      setTimeout(function () {
        window.location.href = "roles.html";
      }, 1000);
    } else {
      mensajeExito.textContent = "";
    }
  });

});
