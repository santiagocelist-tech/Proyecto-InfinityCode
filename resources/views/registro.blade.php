<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de usuario - InfinityCode</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/registro.css') }}">
</head>
<body>

  <div class="auth-pantalla">

    <div class="auth-panel-verde">
      <div class="logo-form"><span class="logo-marca">∞</span>Infinity<span class="ambar-txt">Code</span></div>
      <h2>Tu primer nivel toma tres minutos</h2>
      <p>Crea tu cuenta y elige el rol con el que vas a trabajar dentro del inventario.</p>
      <div class="hero-pildoras">
        <span class="pildora">📦 +500 productos</span>
        <span class="pildora">👥 6 roles</span>
      </div>
    </div>

    <div class="auth-panel-form">
      <div class="tarjeta-form">

        <div class="logo-form solo-movil"><span class="logo-marca">∞</span>Infinity<span class="verde-txt">Code</span></div>
        <h1>Crea tu cuenta</h1>
        <p class="subtitulo">Regístrate para empezar a usar el sistema de inventario</p>

        <form id="form-registro" novalidate>

          <div class="campo">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej: Samuel Pérez" maxlength="50">
            <span class="mensaje-error" id="error-nombre"></span>
          </div>

          <div class="campo">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" maxlength="100">
            <span class="mensaje-error" id="error-correo"></span>
          </div>

          <div class="campo">
            <label for="rol">Tipo de usuario</label>
            <select id="rol" name="rol">
              <option value="">Selecciona un rol</option>
              <option value="cliente">🛒 Cliente</option>
              <option value="vendedor">🧾 Vendedor</option>
              <option value="proveedor">🚚 Proveedor</option>
              <option value="bodeguero">📦 Bodeguero / Almacenista</option>
              <option value="administrador">👑 Administrador</option>
            </select>
            <span class="mensaje-error" id="error-rol"></span>
          </div>

          <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Entre 8 y 20 caracteres" maxlength="20">
            <span class="mensaje-error" id="error-password"></span>
          </div>

          <div class="campo">
            <label for="password2">Confirmar contraseña</label>
            <input type="password" id="password2" name="password2" placeholder="Repite la contraseña" maxlength="20">
            <span class="mensaje-error" id="error-password2"></span>
          </div>

          <button type="submit" class="btn-enviar">Registrarme 🚀</button>

          <p class="mensaje-exito" id="mensaje-exito"></p>
        </form>

        <p class="enlace-alterno">
          ¿Ya tienes cuenta? <a href="login.html">Inicia sesión</a>
        </p>
      </div>
    </div>

  </div>

  <script src="{{ asset('js/registro.js') }}"></script>
</body>
</html>
