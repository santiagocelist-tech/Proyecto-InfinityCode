<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión - InfinityCode</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

  <div class="auth-pantalla">

    <div class="auth-panel-verde">
      <div class="logo-form"><span class="logo-marca">∞</span>Infinity<span class="ambar-txt">Code</span></div>
      <h2>Que tu stock nunca te tome por sorpresa</h2>
      <p>Entra a tu panel y sigue justo donde lo dejaste.</p>
      <div class="hero-pildoras">
        <span class="pildora">📦 Tiempo real</span>
        <span class="pildora">👥 6 roles</span>
      </div>
    </div>

    <div class="auth-panel-form">
      <div class="tarjeta-form">

        <div class="logo-form solo-movil"><span class="logo-marca">∞</span>Infinity<span class="verde-txt">Code</span></div>
        <h1>Bienvenido de nuevo</h1>
        <p class="subtitulo">Ingresa tus datos para acceder al sistema</p>

        <form id="form-login" novalidate>

          <div class="campo">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" maxlength="100">
            <span class="mensaje-error" id="error-correo"></span>
          </div>

          <div class="campo">
            <label for="password">Contraseña</label>
            <div class="campo-password">
              <input type="password" id="password" name="password" placeholder="Tu contraseña" maxlength="20">
              <button type="button" id="btn-ver-password" class="btn-ver">Ver</button>
            </div>
            <span class="mensaje-error" id="error-password"></span>
          </div>

          <div class="campo-checkbox">
            <input type="checkbox" id="recordar">
            <label for="recordar">Recordarme</label>
          </div>

          <button type="submit" class="btn-enviar">Entrar 🚀</button>

          <p class="mensaje-exito" id="mensaje-exito"></p>
        </form>

        <p class="enlace-alterno">
          <a href="olvidarcontrasena.html">¿Olvidaste tu contraseña?</a>
        </p>
        <p class="enlace-alterno">
          ¿No tienes cuenta? <a href="registro.html">Regístrate</a>
        </p>
      </div>
    </div>

  </div>

  <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
