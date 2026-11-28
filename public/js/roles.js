
document.addEventListener("DOMContentLoaded", function () {

  // Lista de productos guardada en memoria
  let inventario = [
    { id: 1, nombre: "Mouse inalámbrico", categoria: "Periféricos", stock: 15 },
    { id: 2, nombre: "Teclado mecánico", categoria: "Periféricos", stock: 0 },
    { id: 3, nombre: "Monitor 24''", categoria: "Pantallas", stock: 8 },
    { id: 4, nombre: "Cable HDMI", categoria: "Accesorios", stock: 30 },
    { id: 5, nombre: "Disco SSD 480GB", categoria: "Almacenamiento", stock: 0 }
  ];

  // Límites de stock: máximo 4 dígitos (9999 unidades) por producto
  const MAX_DIGITOS_STOCK = 4;
  const MAX_STOCK = 9999;

  // Evita escribir más de 4 dígitos (y letras/signos) en los campos numéricos.
  // Nota: maxlength no funciona en input type="number", por eso se hace con JS.
  function limitarDigitos(idInput) {
    const input = document.getElementById(idInput);

    input.addEventListener("keydown", function (e) {
      if (["e", "E", "+", "-", ".", ","].indexOf(e.key) !== -1) {
        e.preventDefault();
      }
    });

    input.addEventListener("input", function () {
      if (input.value.length > MAX_DIGITOS_STOCK) {
        input.value = input.value.slice(0, MAX_DIGITOS_STOCK);
      }
    });
  }

  limitarDigitos("stock-producto");
  limitarDigitos("cantidad-entrada");
  limitarDigitos("cantidad-venta");

  const selectorRol = document.getElementById("selector-rol");
  const nombreUsuarioEl = document.getElementById("nombre-usuario");
  const rolUsuarioEl = document.getElementById("rol-usuario");

  let rolActual = "cliente";

  nombreUsuarioEl.textContent = "Modo de prueba";
  rolUsuarioEl.textContent = rolActual;

  const mensajes = {
    cliente: "Aquí puedes consultar el catálogo y ver qué productos están disponibles.",
    vendedor: "Desde aquí puedes registrar tus ventas y descontar el stock vendido.",
    bodeguero: "Controla el inventario y registra las entradas de mercancía.",
    proveedor: "Agrega nuevos productos que quieras ofrecer al inventario.",
    administrador: "Tienes acceso completo: inventario, ventas, entradas, productos y usuarios."
  };

  function mostrarMensajeDeRol() {
    document.getElementById("mensaje-bienvenida").textContent =
      mensajes[rolActual] || "";
  }

  // Reglas de acceso según el rol
  const enlacesMenu = document.querySelectorAll(".enlace-menu");

  function aplicarReglasDeRol() {
    for (let i = 0; i < enlacesMenu.length; i++) {
      const enlace = enlacesMenu[i];
      const rolesPermitidos = enlace.getAttribute("data-roles");

      if (!rolesPermitidos) {
        enlace.classList.remove("no-permitido");
        continue;
      }

      if (rolesPermitidos.indexOf(rolActual) !== -1) {
        enlace.classList.remove("no-permitido");
      } else {
        enlace.classList.add("no-permitido");
      }
    }
  }

  selectorRol.addEventListener("change", function () {
    rolActual = selectorRol.value;
    rolUsuarioEl.textContent = rolActual;

    mostrarMensajeDeRol();
    aplicarReglasDeRol();
    mostrarPanel("panel-inicio");
  });

  // Mostrar paneles
  function mostrarPanel(idPanel) {
    const paneles = document.querySelectorAll(".panel");

    for (let i = 0; i < paneles.length; i++) {
      paneles[i].classList.add("oculto");
    }

    document.getElementById(idPanel).classList.remove("oculto");

    for (let i = 0; i < enlacesMenu.length; i++) {
      enlacesMenu[i].classList.remove("activo");
    }
  }

  // Navegación del menú
  for (let i = 0; i < enlacesMenu.length; i++) {
    enlacesMenu[i].addEventListener("click", function (evento) {
      evento.preventDefault();

      if (this.classList.contains("no-permitido")) {
        return;
      }

      const idPanel = this.getAttribute("data-panel");

      mostrarPanel(idPanel);
      this.classList.add("activo");

      if (idPanel === "panel-inventario") {
        pintarTablaInventario();
      }

      if (idPanel === "panel-ventas") {
        llenarSelectProductos("producto-venta");
      }

      if (idPanel === "panel-entradas") {
        llenarSelectProductos("producto-entrada");
      }
    });
  }

  // Resumen del inventario
  function actualizarResumen() {
    let totalStock = 0;
    let totalAgotados = 0;

    for (let i = 0; i < inventario.length; i++) {
      totalStock += inventario[i].stock;

      if (inventario[i].stock === 0) {
        totalAgotados++;
      }
    }

    document.getElementById("total-productos").textContent =
      inventario.length;

    document.getElementById("total-agotados").textContent =
      totalAgotados;

    document.getElementById("total-stock").textContent =
      totalStock;
  }

  // Tabla de inventario
  function pintarTablaInventario() {
    const cuerpoTabla = document.getElementById("cuerpo-tabla-inventario");
    cuerpoTabla.innerHTML = "";

    for (let i = 0; i < inventario.length; i++) {
      const producto = inventario[i];
      const disponible = producto.stock > 0;
      const claseEstado = disponible
        ? "estado-disponible"
        : "estado-agotado";
      const textoEstado = disponible ? "Disponible" : "Agotado";

      const fila = document.createElement("tr");

      fila.innerHTML =
        "<td>" + producto.nombre + "</td>" +
        "<td>" + producto.categoria + "</td>" +
        "<td>" + producto.stock + "</td>" +
        "<td class='" + claseEstado + "'>" + textoEstado + "</td>" +
        "<td></td>";

      const celdaAcciones = fila.lastElementChild;

      // Botón para restar una unidad
      const btnRestar = document.createElement("button");
      btnRestar.textContent = "- 1 unidad";
      btnRestar.className = "btn-accion";

      btnRestar.addEventListener("click", function () {
        if (producto.stock > 0) {
          producto.stock--;

          pintarTablaInventario();
          actualizarResumen();
          llenarSelectProductos("producto-venta");
          llenarSelectProductos("producto-entrada");
        } else {
          alert("Este producto ya tiene 0 unidades.");
        }
      });

      // Botón para eliminar un producto
      const btnEliminar = document.createElement("button");
      btnEliminar.textContent = "Eliminar";
      btnEliminar.className = "btn-accion";
      btnEliminar.style.marginLeft = "5px";

      btnEliminar.addEventListener("click", function () {
        if (confirm("¿Seguro que quieres eliminar este producto?")) {
          inventario = inventario.filter(function (p) {
            return p.id !== producto.id;
          });

          pintarTablaInventario();
          actualizarResumen();
          llenarSelectProductos("producto-venta");
          llenarSelectProductos("producto-entrada");
        }
      });

      celdaAcciones.appendChild(btnRestar);
      celdaAcciones.appendChild(btnEliminar);
      cuerpoTabla.appendChild(fila);
    }
  }

  // Listas desplegables de productos
  function llenarSelectProductos(idSelect) {
    const select = document.getElementById(idSelect);
    select.innerHTML = "";

    for (let i = 0; i < inventario.length; i++) {
      const producto = inventario[i];
      const opcion = document.createElement("option");

      opcion.value = producto.id;
      opcion.textContent =
        producto.nombre + " (stock: " + producto.stock + ")";

      select.appendChild(opcion);
    }
  }

  // Buscar producto por ID
  function buscarProducto(id) {
    for (let i = 0; i < inventario.length; i++) {
      if (inventario[i].id === id) {
        return inventario[i];
      }
    }

    return null;
  }

  // Registrar venta
  const formVenta = document.getElementById("form-venta");
  const mensajeVenta = document.getElementById("mensaje-venta");

  formVenta.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const idProducto =
      Number(document.getElementById("producto-venta").value);

    const cantidad =
      Number(document.getElementById("cantidad-venta").value);

    const producto = buscarProducto(idProducto);

    if (!producto) {
      return;
    }

    if (!Number.isInteger(cantidad) || cantidad <= 0) {
      mensajeVenta.style.color = "#c0392b";
      mensajeVenta.textContent =
        "La cantidad debe ser un número entero mayor a 0.";
      return;
    }

    if (cantidad > MAX_STOCK) {
      mensajeVenta.style.color = "#c0392b";
      mensajeVenta.textContent =
        "La cantidad no puede superar " + MAX_STOCK + " unidades.";
      return;
    }

    if (cantidad > producto.stock) {
      mensajeVenta.style.color = "#c0392b";
      mensajeVenta.textContent =
        "No hay suficiente stock de " + producto.nombre + ".";
      return;
    }

    producto.stock -= cantidad;

    mensajeVenta.style.color = "#167d42";
    mensajeVenta.textContent =
      "Venta registrada: " + cantidad +
      " unidad(es) de " + producto.nombre + ".";

    llenarSelectProductos("producto-venta");
    actualizarResumen();
    pintarTablaInventario();
  });

  // Registrar entrada de mercancía
  const formEntrada = document.getElementById("form-entrada");
  const mensajeEntrada = document.getElementById("mensaje-entrada");

  formEntrada.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const idProducto =
      Number(document.getElementById("producto-entrada").value);

    const cantidad =
      Number(document.getElementById("cantidad-entrada").value);

    const producto = buscarProducto(idProducto);

    if (!producto) {
      return;
    }

    if (!Number.isInteger(cantidad) || cantidad <= 0) {
      mensajeEntrada.style.color = "#c0392b";
      mensajeEntrada.textContent =
        "La cantidad debe ser un número entero mayor a 0.";
      return;
    }

    if (producto.stock + cantidad > MAX_STOCK) {
      const disponible = MAX_STOCK - producto.stock;
      mensajeEntrada.style.color = "#c0392b";
      mensajeEntrada.textContent =
        "Límite de " + MAX_STOCK + " unidades por producto. " +
        (disponible > 0
          ? "Solo puedes agregar " + disponible + " más a " + producto.nombre + "."
          : producto.nombre + " ya está en el máximo.");
      return;
    }

    producto.stock += cantidad;

    mensajeEntrada.style.color = "#167d42";
    mensajeEntrada.textContent =
      "Entrada registrada: +" + cantidad +
      " unidad(es) de " + producto.nombre + ".";

    llenarSelectProductos("producto-entrada");
    actualizarResumen();
    pintarTablaInventario();
  });

  // Agregar producto nuevo al catálogo
  const formProducto = document.getElementById("form-producto");
  const mensajeProducto = document.getElementById("mensaje-producto");

  formProducto.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const nombre =
      document.getElementById("nombre-producto").value.trim();

    const categoria =
      document.getElementById("categoria-producto").value.trim();

    const stock =
      Number(document.getElementById("stock-producto").value);

    // Validar nombre y categoría
    if (nombre === "" || categoria === "") {
      mensajeProducto.style.color = "#c0392b";
      mensajeProducto.textContent =
        "Completa el nombre y la categoría del producto.";
      return;
    }

    // Validar stock
    if (!Number.isInteger(stock) || stock < 0) {
      mensajeProducto.style.color = "#c0392b";
      mensajeProducto.textContent =
        "El stock debe ser un número entero no negativo.";
      return;
    }

    if (stock > MAX_STOCK) {
      mensajeProducto.style.color = "#c0392b";
      mensajeProducto.textContent =
        "El stock inicial no puede superar " + MAX_STOCK + " unidades (máximo " + MAX_DIGITOS_STOCK + " dígitos).";
      return;
    }

    // IMPORTANTE: comprobar el límite ANTES de agregar
    if (inventario.length >= 100) {
      mensajeProducto.style.color = "#c0392b";
      mensajeProducto.textContent =
        "Límite alcanzado: no puedes tener más de 100 productos.";
      return;
    }

    // Crear un ID que no se repita
    const nuevoId = Math.max(
      0,
      ...inventario.map(function (producto) {
        return producto.id;
      })
    ) + 1;

    // Agregar el producto solo si pasó todas las validaciones
    inventario.push({
      id: nuevoId,
      nombre: nombre,
      categoria: categoria,
      stock: stock
    });

    mensajeProducto.style.color = "#167d42";
    mensajeProducto.textContent =
      'Producto "' + nombre + '" agregado. Total: ' +
      inventario.length + " de 100.";

    formProducto.reset();

    actualizarResumen();
    pintarTablaInventario();
    llenarSelectProductos("producto-venta");
    llenarSelectProductos("producto-entrada");
  });

  // Cerrar sesión
  document.getElementById("btn-salir").addEventListener("click", function () {
    window.location.href = "login.html";
  });

  // Valores iniciales al cargar la página
  mostrarMensajeDeRol();
  aplicarReglasDeRol();
  actualizarResumen();
  llenarSelectProductos("producto-venta");
  llenarSelectProductos("producto-entrada");

});
