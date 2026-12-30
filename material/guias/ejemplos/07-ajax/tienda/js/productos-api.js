// Guía 7: consumo del servicio TiendaApi con fetch (AJAX). API_URL la define la página PHP.
const $ = (id) => document.getElementById(id);
let sesion = JSON.parse(sessionStorage.getItem('sesion') || 'null'); // { token, nombre, rol }

// Llama al servicio: agrega el token y convierte los errores HTTP en mensajes.
async function api(ruta, opciones = {}) {
  const encabezados = { 'Content-Type': 'application/json' };
  if (sesion) encabezados.Authorization = 'Bearer ' + sesion.token;
  const resp = await fetch(API_URL + ruta, { ...opciones, headers: encabezados });
  const datos = resp.status === 204 ? null : await resp.json().catch(() => null);
  if (resp.status === 401) {
    salir();
    throw new Error('Su sesión venció. Ingrese de nuevo.');
  }
  if (!resp.ok) {
    const detalle = datos?.errors ? Object.values(datos.errors).flat().join(' ') : datos?.mensaje;
    throw new Error(detalle || 'Error ' + resp.status + ' del servicio.');
  }
  return datos;
}

let ocultar;
function mostrar(texto, tipo = 'danger') {
  const caja = $('mensaje');
  caja.className = 'alert alert-' + tipo;
  caja.textContent = texto;
  clearTimeout(ocultar);
  ocultar = setTimeout(() => caja.classList.add('d-none'), 4000);
}

// Dibuja la tabla con textContent: los datos nunca se interpretan como HTML (evita XSS).
function dibujar(productos) {
  const cuerpo = $('filas');
  cuerpo.replaceChildren();
  for (const p of productos) {
    const fila = cuerpo.insertRow();
    for (const valor of [p.codigo, p.nombre, p.categoria, p.precio.toFixed(2), p.stock]) {
      fila.insertCell().textContent = valor;
    }
    fila.cells[3].className = fila.cells[4].className = 'text-end';
    const acciones = fila.insertCell();
    acciones.className = 'text-end';
    if (sesion.rol === 'administrador') {
      const boton = document.createElement('button');
      boton.className = 'btn btn-sm btn-outline-danger';
      boton.textContent = 'Eliminar';
      boton.onclick = () => eliminar(p);
      acciones.append(boton);
    }
  }
}

async function cargarProductos() {
  const texto = $('buscar').value.trim();
  try {
    dibujar(await api('/productos?buscar=' + encodeURIComponent(texto)));
  } catch (e) { mostrar(e.message); }
}

async function cargarCategorias() {
  const lista = await api('/categorias');
  $('n-categoria').replaceChildren(...lista.map((c) => new Option(c.nombre, c.id)));
}

async function eliminar(p) {
  if (!confirm('¿Eliminar ' + p.nombre + '?')) return;
  try {
    await api('/productos/' + p.id, { method: 'DELETE' });
    mostrar('Producto eliminado.', 'success');
    cargarProductos();
  } catch (e) { mostrar(e.message); }
}

function entrar() {
  $('form-login').classList.add('d-none');
  $('zona-app').classList.remove('d-none');
  $('quien').classList.remove('d-none');
  $('quien-nombre').textContent = sesion.nombre + ' (' + sesion.rol + ')';
  $('form-nuevo').classList.toggle('d-none', !['administrador', 'inventario'].includes(sesion.rol));
  cargarCategorias().catch((e) => mostrar(e.message));
  cargarProductos();
}

function salir() {
  sesion = null;
  sessionStorage.removeItem('sesion');
  $('zona-app').classList.add('d-none');
  $('quien').classList.add('d-none');
  $('form-login').classList.remove('d-none');
}

$('form-login').addEventListener('submit', async (ev) => {
  ev.preventDefault(); // no recarga la página
  try {
    const resp = await fetch(API_URL + '/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ usuario: $('usuario').value, clave: $('clave').value }),
    });
    if (!resp.ok) throw new Error('Usuario o contraseña incorrectos.');
    sesion = await resp.json();
    sessionStorage.setItem('sesion', JSON.stringify(sesion));
    $('clave').value = '';
    entrar();
  } catch (e) {
    mostrar(e.message === 'Failed to fetch' ? 'No se pudo conectar con el servicio (¿está encendido? ¿CORS?).' : e.message);
  }
});

$('form-nuevo').addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const producto = {
    codigo: $('n-codigo').value,
    nombre: $('n-nombre').value,
    categoriaId: Number($('n-categoria').value),
    precio: Number($('n-precio').value),
    stock: Number($('n-stock').value),
  };
  try {
    const nuevo = await api('/productos', { method: 'POST', body: JSON.stringify(producto) });
    mostrar('Producto ' + nuevo.codigo + ' registrado.', 'success');
    ev.target.reset();
    cargarProductos();
  } catch (e) { mostrar(e.message); }
});

// Búsqueda mientras escribe: espera 300 ms sin teclear antes de llamar al servicio.
let espera;
$('buscar').addEventListener('input', () => {
  clearTimeout(espera);
  espera = setTimeout(cargarProductos, 300);
});

$('btn-salir').addEventListener('click', salir);
if (sesion) entrar();
