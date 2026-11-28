// resalta en el menú el link de la página en la que estamos
document.addEventListener("DOMContentLoaded", function () {
  const enlaces = document.querySelectorAll(".nav-links a");
  const paginaActual = window.location.pathname.split("/").pop();

  for (let i = 0; i < enlaces.length; i++) {
    const enlace = enlaces[i];
    if (enlace.getAttribute("href") === paginaActual) {
      enlace.style.fontWeight = "bold";
      enlace.style.color = "#167d42";
    }
  }
});
