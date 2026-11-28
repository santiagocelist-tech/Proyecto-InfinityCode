<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - InfinityCode</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/roles.css') }}">
</head>
<body>

  <header class="topbar">
    <div class="logo"><span class="logo-marca">∞</span>Infinity<span class="verde-txt">Code</span></div>

    <div class="usuario-actual">
      <div class="info-usuario">
        <strong id="nombre-usuario">Invitado</strong>
        <span id="rol-usuario">Sin rol</span>
      </div>

      <select id="selector-rol" title="Cambiar rol (solo para pruebas)">
        <option value="cliente">Ver como: Cliente</option>
        <option value="vendedor">Ver como: Vendedor</option>
        <option value="proveedor">Ver como: Proveedor</option>
        <option value="bodeguero">Ver como: Bodeguero</option>
        <option value="administrador">Ver como: Administrador</option>
      </select>

      <button id="btn-salir" class="btn-salir">Salir</button>
    </div>
  </header>

  <div class="contenedor-principal">

    <aside class="sidebar">
      <nav>
        <a href="#" class="enlace-menu activo" data-panel="panel-inicio"><span>🏠</span>Inicio</a>
        <a href="#" class="enlace-menu" data-panel="panel-inventario"><span>📦</span>Inventario</a>
        <a href="#" class="enlace-menu" data-panel="panel-ventas" data-roles="vendedor,administrador"><span>🧾</span>Ventas</a>
        <a href="#" class="enlace-menu" data-panel="panel-entradas" data-roles="bodeguero,administrador"><span>📥</span>Entradas de stock</a>
        <a href="#" class="enlace-menu" data-panel="panel-productos" data-roles="proveedor,administrador"><span>🚚</span>Catálogo / Proveedor</a>
        <a href="#" class="enlace-menu" data-panel="panel-usuarios" data-roles="administrador"><span>👥</span>Usuarios</a>
      </nav>
    </aside>

    <main class="contenido">

      <section id="panel-inicio" class="panel">
        <h1>Bienvenido a InfinityCode 👋</h1>
        <p id="mensaje-bienvenida">Selecciona un rol para ver su panel correspondiente.</p>

        <div class="tarjetas-resumen">
          <div class="tarjeta-resumen tarjeta-verde">
            <span class="numero" id="total-productos">0</span>
            <span class="etiqueta">Productos totales</span>
          </div>
          <div class="tarjeta-resumen tarjeta-rosa">
            <span class="numero" id="total-agotados">0</span>
            <span class="etiqueta">Productos agotados</span>
          </div>
          <div class="tarjeta-resumen tarjeta-azul">
            <span class="numero" id="total-stock">0</span>
            <span class="etiqueta">Unidades en stock</span>
          </div>
        </div>
      </section>

      <section id="panel-inventario" class="panel oculto">
        <h1>Inventario 📦</h1>
        <p class="descripcion-panel">Consulta la disponibilidad de los productos.</p>

        <table class="tabla-inventario">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Categoría</th>
              <th>Stock</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="cuerpo-tabla-inventario">
          </tbody>
        </table>
      </section>

      <section id="panel-ventas" class="panel oculto">
        <h1>Registrar venta 🧾</h1>
        <p class="descripcion-panel">Selecciona un producto y la cantidad vendida. El stock se descuenta automáticamente.</p>

        <form id="form-venta" class="formulario-simple">
          <div class="campo">
            <label for="producto-venta">Producto</label>
            <select id="producto-venta"></select>
          </div>
          <div class="campo">
            <label for="cantidad-venta">Cantidad</label>
            <input type="number" id="cantidad-venta" min="1" max="9999" value="1">
          </div>
          <button type="submit" class="btn-accion">Registrar venta</button>
        </form>
        <p class="mensaje-estado" id="mensaje-venta"></p>
      </section>

      <section id="panel-entradas" class="panel oculto">
        <h1>Entrada de mercancía 📥</h1>
        <p class="descripcion-panel">Registra el ingreso de nuevas unidades al inventario.</p>

        <form id="form-entrada" class="formulario-simple">
          <div class="campo">
            <label for="producto-entrada">Producto</label>
            <select id="producto-entrada"></select>
          </div>
          <div class="campo">
            <label for="cantidad-entrada">Cantidad que ingresa</label>
            <input type="number" id="cantidad-entrada" min="1" max="9999" value="1">
          </div>
          <button type="submit" class="btn-accion">Registrar entrada</button>
        </form>
        <p class="mensaje-estado" id="mensaje-entrada"></p>
      </section>

      <section id="panel-productos" class="panel oculto">
        <h1>Agregar producto al catálogo 🚚</h1>
        <p class="descripcion-panel">Propón nuevos productos para el inventario.</p>

        <form id="form-producto" class="formulario-simple">
          <div class="campo">
            <label for="nombre-producto">Nombre del producto</label>
            <input type="text" id="nombre-producto" placeholder="Ej: Teclado mecánico">
          </div>
          <div class="campo">
            <label for="categoria-producto">Categoría</label>
            <input type="text" id="categoria-producto" placeholder="Ej: Periféricos">
          </div>
          <div class="campo">
            <label for="stock-producto">Stock inicial</label>
            <input type="number" id="stock-producto" min="0" max="9999" value="0">
          </div>
          <button type="submit" class="btn-accion">Agregar producto</button>
        </form>
        <p class="mensaje-estado" id="mensaje-producto"></p>
      </section>

      <section id="panel-usuarios" class="panel oculto">
        <h1>Usuarios del sistema 👥</h1>
        <p class="descripcion-panel">Roles disponibles en InfinityCode.</p>

        <ul class="lista-roles">
          <li><span class="rol-punto punto-blanco">🛒</span><div><strong>Cliente</strong><p>Consulta el catálogo y la disponibilidad de productos.</p></div></li>
          <li><span class="rol-punto punto-blanco">🙂</span><div><strong>Usuario</strong><p>Acceso básico, ve su perfil y notificaciones.</p></div></li>
          <li><span class="rol-punto punto-rosa">🧾</span><div><strong>Vendedor</strong><p>Registra ventas y descuenta stock.</p></div></li>
          <li><span class="rol-punto punto-azul">📦</span><div><strong>Bodeguero</strong><p>Registra entradas de mercancía y controla el stock.</p></div></li>
          <li><span class="rol-punto punto-amarillo">🚚</span><div><strong>Proveedor</strong><p>Agrega productos nuevos al catálogo.</p></div></li>
          <li><span class="rol-punto punto-admin">👑</span><div><strong>Administrador</strong><p>Tiene acceso completo a todos los módulos.</p></div></li>
        </ul>
      </section>

    </main>
  </div>

<script src="{{ asset('js/roles.js') }}"></script>
</body>
</html>
