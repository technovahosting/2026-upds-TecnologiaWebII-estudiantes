// Pantalla de productos: grilla, búsqueda, validación al vuelo y CRUD con AJAX.

const $ = (id) => document.getElementById(id);
const tbody = document.querySelector("#tabla tbody");
const form = $("formProducto");
const campos = ["codigo", "nombre", "categoriaId", "precio", "stock", "vence"];

// ---------- Mensajes ----------
function avisar(texto, tipo = "success") {
  const aviso = $("aviso");
  aviso.className = "alert alert-" + tipo;
  aviso.textContent = texto;
}

function marcarError(campo, texto) {
  const entrada = $(campo);
  const caja = form.querySelector(`[data-error="${campo}"]`);
  entrada.classList.toggle("is-invalid", Boolean(texto));
  if (caja) caja.textContent = texto || "";
}

function limpiarErrores() {
  campos.forEach((c) => marcarError(c, ""));
}

// ---------- Sesión (clase 19) ----------
function puede(...roles) {
  return roles.includes(Api.sesion?.rol);
}

function mostrarSegunSesion() {
  const conSesion = Boolean(Api.token);
  $("zonaLogin").classList.toggle("d-none", conSesion);
  $("zonaApp").classList.toggle("d-none", !conSesion);
  if (!conSesion) {
    tbody.replaceChildren();
    return;
  }
  $("quien").textContent = `${Api.sesion.nombre} (${Api.sesion.rol})`;
  // Ocultar botones solo ayuda al usuario; quien de verdad protege es el servicio (401 y 403).
  $("zonaForm").classList.toggle("d-none", !puede("administrador", "inventario"));
  cargarCategorias();
  cargarProductos($("buscar").value.trim());
}

$("formLogin").addEventListener("submit", async (e) => {
  e.preventDefault();
  try {
    const datos = await Api.pedir("POST", "/api/login", { usuario: $("usuario").value, clave: $("clave").value });
    Api.guardarSesion(datos);
    $("clave").value = "";
    avisar("Bienvenido, " + datos.nombre + ".");
    mostrarSegunSesion();
  } catch (err) {
    avisar(err.message, "danger");
  }
});

$("btnSalir").addEventListener("click", () => {
  Api.cerrarSesion();
  avisar("Sesión cerrada.", "secondary");
  mostrarSegunSesion();
});

document.addEventListener("sesion-vencida", () => {
  avisar("Su sesión venció. Vuelva a iniciar sesión.", "warning");
  mostrarSegunSesion();
});

// ---------- Grilla y búsqueda (clase 18) ----------
async function cargarCategorias() {
  try {
    const categorias = await Api.pedir("GET", "/api/categorias");
    const select = $("categoriaId");
    select.length = 1; // deja la opción «Elija una categoría»
    for (const c of categorias) {
      select.add(new Option(c.nombre, c.id));
    }
  } catch (err) {
    avisar(err.message, "danger");
  }
}

async function cargarProductos(texto = "") {
  try {
    const productos = await Api.pedir("GET", "/api/productos?q=" + encodeURIComponent(texto));
    dibujarTabla(productos);
    // Autocompletado: las sugerencias del buscador salen de la misma respuesta.
    $("sugerencias").replaceChildren(...productos.map((p) => new Option(p.nombre)));
  } catch (err) {
    avisar(err.message, "danger");
  }
}

function dibujarTabla(productos) {
  tbody.replaceChildren();
  $("vacio").classList.toggle("d-none", productos.length > 0);
  for (const p of productos) {
    const fila = tbody.insertRow();
    // textContent (no innerHTML): un nombre con etiquetas HTML se muestra como texto (evita XSS).
    fila.insertCell().textContent = p.codigo;
    fila.insertCell().textContent = p.nombre;
    fila.insertCell().textContent = p.categoria;
    const precio = fila.insertCell();
    precio.className = "text-end";
    precio.textContent = Number(p.precio).toFixed(2);
    const stock = fila.insertCell();
    stock.className = "text-end";
    stock.textContent = p.stock;
    if (p.stock === 0) {
      const marca = document.createElement("span");
      marca.className = "badge bg-danger ms-1";
      marca.textContent = "Sin stock";
      stock.append(marca);
    }
    fila.insertCell().textContent = p.vence ?? "—";

    const acciones = fila.insertCell();
    acciones.className = "text-nowrap";
    if (puede("administrador", "inventario")) {
      acciones.append(boton("Editar", "btn-outline-primary", "editar", p.id));
    }
    if (puede("administrador")) {
      acciones.append(boton("Eliminar", "btn-outline-danger ms-1", "eliminar", p.id));
    }
  }
}

function boton(texto, clases, accion, id) {
  const b = document.createElement("button");
  b.type = "button";
  b.className = "btn btn-sm " + clases;
  b.textContent = texto;
  b.dataset.accion = accion;
  b.dataset.id = id;
  return b;
}

// Espera 300 ms sin teclear antes de consultar: menos peticiones al servicio.
let espera;
$("buscar").addEventListener("input", () => {
  clearTimeout(espera);
  espera = setTimeout(() => cargarProductos($("buscar").value.trim()), 300);
});

// ---------- Validación al vuelo del código (clase 18) ----------
$("codigo").addEventListener("blur", async () => {
  const codigo = $("codigo").value.trim();
  if (codigo === "") return;
  try {
    const url = "/api/productos/existe?codigo=" + encodeURIComponent(codigo) + "&excepto=" + ($("id").value || 0);
    const { existe } = await Api.pedir("GET", url);
    marcarError("codigo", existe ? "Ese código ya está registrado." : "");
  } catch (err) {
    avisar(err.message, "danger");
  }
});

// ---------- Crear y modificar (clases 18 y 19) ----------
function leerFormulario() {
  return {
    codigo: $("codigo").value.trim(),
    nombre: $("nombre").value.trim(),
    categoriaId: Number($("categoriaId").value),
    proveedorId: $("proveedorId").value ? Number($("proveedorId").value) : null,
    precio: Number($("precio").value),
    stock: Number($("stock").value),
    vence: $("vence").value || null,
  };
}

function limpiarFormulario() {
  form.reset();
  $("id").value = "";
  $("proveedorId").value = "";
  $("stock").disabled = false;
  $("tituloForm").textContent = "Nuevo producto";
  limpiarErrores();
}

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  limpiarErrores();
  const id = $("id").value;
  try {
    if (id) {
      await Api.pedir("PUT", "/api/productos/" + id, leerFormulario());
      avisar("Producto modificado.");
    } else {
      const nuevo = await Api.pedir("POST", "/api/productos", leerFormulario());
      avisar(`Producto ${nuevo.codigo} registrado.`);
    }
    limpiarFormulario();
    cargarProductos($("buscar").value.trim());
  } catch (err) {
    for (const [campo, mensajes] of Object.entries(err.errores ?? {})) {
      if ($(campo)) marcarError(campo, mensajes[0]);
    }
    avisar(err.message, "danger");
  }
});

$("btnCancelar").addEventListener("click", limpiarFormulario);

// ---------- Editar y eliminar desde la grilla (clase 19) ----------
tbody.addEventListener("click", async (e) => {
  const b = e.target.closest("button[data-accion]");
  if (!b) return;
  try {
    if (b.dataset.accion === "editar") {
      const p = await Api.pedir("GET", "/api/productos/" + b.dataset.id);
      limpiarErrores();
      $("id").value = p.id;
      $("proveedorId").value = p.proveedorId ?? "";
      $("codigo").value = p.codigo;
      $("nombre").value = p.nombre;
      $("categoriaId").value = p.categoriaId;
      $("precio").value = p.precio;
      $("stock").value = p.stock;
      $("stock").disabled = true; // el stock cambia con movimientos, no aquí
      $("vence").value = p.vence ?? "";
      $("tituloForm").textContent = "Modificar " + p.codigo;
      $("codigo").focus();
    } else if (b.dataset.accion === "eliminar") {
      if (!confirm("¿Eliminar el producto? Esta acción no se puede deshacer.")) return;
      await Api.pedir("DELETE", "/api/productos/" + b.dataset.id);
      avisar("Producto eliminado.");
      cargarProductos($("buscar").value.trim());
    }
  } catch (err) {
    avisar(err.message, "danger");
  }
});

mostrarSegunSesion();
