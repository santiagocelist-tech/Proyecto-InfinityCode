document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("form-recuperar");
  const campoCorreo = document.getElementById("correo");
  const errorCorreo = document.getElementById("error-correo");

  const pasoCorreo = document.getElementById("paso-correo");
  const pasoConfirmacion = document.getElementById("paso-confirmacion");
  const correoMostrado = document.getElementById("correo-mostrado");
  const btnReenviar = document.getElementById("btn-reenviar");

  const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  form.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const valorCorreo = campoCorreo.value.trim();

    if (!regexCorreo.test(valorCorreo)) {
      errorCorreo.textContent = "Escribe un correo válido.";
      return;
    }

    errorCorreo.textContent = "";
    correoMostrado.textContent = valorCorreo;

    pasoCorreo.classList.add("oculto");
    pasoConfirmacion.classList.remove("oculto");
  });

  btnReenviar.addEventListener("click", function () {
    pasoConfirmacion.classList.add("oculto");
    pasoCorreo.classList.remove("oculto");
    campoCorreo.value = "";
  });

});
