<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InfinityCode - Gestión de Inventarios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landingpage.css') }}">
</head>
<body>

  <!-- Barra de navegación -->
  <header class="navbar">
    <div class="logo"><span class="logo-marca">∞</span>Infinity<span class="verde-txt">Code</span></div>
    <nav class="nav-links">
      <a href="{{ url('/') }}">Inicio</a>
      <a href="#funciones">Funciones</a>
      <a href="{{ url('/roles') }}">Roles</a>
      <a href="{{ url('/login') }}">Iniciar sesión</a>
      <a href="{{ url('/registro') }}" class="btn-nav">Registrarse</a>
    </nav>
  </header>

  <!-- Sección principal (hero a todo color) -->
  <section class="hero">
    <span class="hero-etiqueta">✨ Proyecto formativo SENA</span>
    <h1>Organiza tu inventario <span class="subrayado">jugando</span>, no sufriendo</h1>
    <p>Entradas, salidas y stock en tiempo real, con un panel distinto para cada
      persona del equipo. Sin Excel perdido, sin conteos a mano.</p>

    <div class="hero-botones">
      <a href="{{ url('/registro') }}" class="btn-nav">Crear cuenta 🚀</a>
      <a href="{{ url('/login') }}" class="btn btn-fantasma">Ya tengo cuenta</a>
    </div>

    <div class="hero-pildoras">
      <span class="pildora">📦 +500 productos</span>
      <span class="pildora">⚡ Stock en tiempo real</span>
      <span class="pildora">👥 6 roles distintos</span>
    </div>
  </section>

  <!-- Sección de características: línea de tiempo escalonada -->
  <section class="caracteristicas" id="funciones">
    <div class="seccion-encabezado">
      <h2>¿Qué puedes hacer con InfinityCode?</h2>
      <p>Cuatro piezas que trabajan juntas para que nunca pierdas de vista tu stock.</p>
    </div>

    <div class="linea-tiempo">
      <div class="paso paso-izq">
        <div class="paso-num chip-verde">1</div>
        <div class="paso-texto">
          <h3>📦 Control de stock</h3>
          <p>Consulta en segundos si un producto está disponible o agotado.</p>
        </div>
      </div>
      <div class="paso paso-der">
        <div class="paso-num chip-rosa">2</div>
        <div class="paso-texto">
          <h3>🧾 Registro de ventas</h3>
          <p>Los vendedores registran salidas de productos de forma rápida.</p>
        </div>
      </div>
      <div class="paso paso-izq">
        <div class="paso-num chip-azul">3</div>
        <div class="paso-texto">
          <h3>🚚 Gestión de proveedores</h3>
          <p>Los proveedores actualizan el catálogo y las entradas de mercancía.</p>
        </div>
      </div>
      <div class="paso paso-der">
        <div class="paso-num chip-amarillo">4</div>
        <div class="paso-texto">
          <h3>🔐 Roles y permisos</h3>
          <p>Cada usuario ve solo lo que necesita, según su rol asignado.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Sección de roles: fila de avatares de colores -->
  <section class="roles" id="roles">
    <div class="seccion-encabezado claro">
      <h2>Un panel distinto para cada rol</h2>
      <p>Así se distribuyen los permisos dentro de InfinityCode.</p>
    </div>

    <div class="avatares">
      <div class="avatar">
        <div class="avatar-circulo av-admin">👑</div>
        <span class="avatar-nombre">Administrador</span>
        <span class="avatar-desc">Todos los módulos</span>
      </div>
      <div class="avatar">
        <div class="avatar-circulo av-rosa">🧾</div>
        <span class="avatar-nombre">Vendedor</span>
        <span class="avatar-desc">Registra ventas</span>
      </div>
      <div class="avatar">
        <div class="avatar-circulo av-azul">📦</div>
        <span class="avatar-nombre">Bodeguero</span>
        <span class="avatar-desc">Entradas de stock</span>
      </div>
      <div class="avatar">
        <div class="avatar-circulo av-amarillo">🚚</div>
        <span class="avatar-nombre">Proveedor</span>
        <span class="avatar-desc">Agrega productos</span>
      </div>
      <div class="avatar">
        <div class="avatar-circulo av-blanco">🙂</div>
        <span class="avatar-nombre">Usuario</span>
        <span class="avatar-desc">Perfil y avisos</span>
      </div>
      <div class="avatar">
        <div class="avatar-circulo av-blanco">🛒</div>
        <span class="avatar-nombre">Cliente</span>
        <span class="avatar-desc">Ve el catálogo</span>
      </div>
    </div>
  </section>

  <!-- Llamado a la acción final: franja inclinada -->
  <section class="cta-final">
    <div class="cta-fondo"></div>
    <h2>Empieza a organizar tu inventario hoy</h2>
    <a href="registro.html" class="btn btn-blanco btn-grande">Crear cuenta gratis</a>
  </section>

  <!-- Pie de página -->
  <footer class="footer">
    <p>Proyecto formativo SENA &mdash; InfinityCode &copy; 2026</p>
  </footer>

  <script src="{{ asset('js/ladingpage.js') }}"></script>
</body>
</html>
