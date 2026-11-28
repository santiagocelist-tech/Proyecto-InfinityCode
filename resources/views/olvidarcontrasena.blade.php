<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña - InfinityCode</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/olvidarcontrasena.css') }}">
</head>
<body>

  <div class="auth-pantalla">

    <div class="auth-panel-verde">
      <div class="logo-form"><span class="logo-marca">∞</span>Infinity<span class="ambar-txt">Code</span></div>
      <h2>Te ayudamos a volver a entrar</h2>
      <p>Pasa en un par de minutos, sin vueltas.</p>
      <div class="hero-pildoras">
        <span class="pildora">🔒 Proceso seguro</span>
      </div>
    </div>

    <div class="auth-panel-form">
      <div class="tarjeta-form">

        <div class="logo-form solo-movil"><span class="logo-marca">∞</span>Infinity<span class="verde-txt">Code</span></div>

        <div id="paso-correo">
          <h1>Recuperar contraseña</h1>
          <p class="subtitulo">
            Escribe tu correo y te enviaremos instrucciones para recuperar tu cuenta.
          </p>

          <form id="form-recuperar" novalidate>
            <div class="campo">
              <label for="correo">Correo electrónico</label>
              <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com">
              <span class="mensaje-error" id="error-correo"></span>
            </div>

            <button type="submit" class="btn-enviar">Enviar instrucciones 📩</button>
          </form>
        </div>

        <div id="paso-confirmacion" class="oculto">
          <div class="icono-exito">✔</div>
          <h1>Revisa tu correo</h1>
          <p class="subtitulo">
            Si el correo <strong id="correo-mostrado"></strong> está registrado,
            te enviamos un enlace para restablecer tu contraseña.
          </p>
          <button id="btn-reenviar" class="btn-secundario">Enviar de nuevo</button>
        </div>

        <p class="enlace-alterno">
          <a href="login.html">Volver a iniciar sesión</a>
        </p>
      </div>
    </div>

  </div>

    <script src="{{ asset('js/olvidarcontrasena.js') }}"></script>
</body>
</html>
