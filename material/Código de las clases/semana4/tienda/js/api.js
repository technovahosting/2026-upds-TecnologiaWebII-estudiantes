// Cliente del servicio TiendaApi: todas las llamadas con fetch pasan por aquí.

class ErrorApi extends Error {
  constructor(estado, mensaje, errores = {}) {
    super(mensaje);
    this.estado = estado;     // código HTTP (0 si no hubo respuesta)
    this.errores = errores;   // errores por campo: { codigo: ["..."], precio: ["..."] }
  }
}

const Api = {
  // La página PHP escribe la dirección del servicio en <meta name="api-url">.
  url: document.querySelector('meta[name="api-url"]').content,

  // El token se guarda en sessionStorage: se borra al cerrar la pestaña.
  get token() {
    return sessionStorage.getItem("token");
  },

  get sesion() {
    return JSON.parse(sessionStorage.getItem("sesion") || "null");
  },

  guardarSesion(datos) {
    sessionStorage.setItem("token", datos.token);
    sessionStorage.setItem("sesion", JSON.stringify({ usuario: datos.usuario, nombre: datos.nombre, rol: datos.rol }));
  },

  cerrarSesion() {
    sessionStorage.removeItem("token");
    sessionStorage.removeItem("sesion");
  },

  // pedir("GET", "/api/productos") o pedir("POST", "/api/productos", { ... })
  async pedir(metodo, ruta, cuerpo) {
    const opciones = { method: metodo, headers: { Accept: "application/json" } };
    if (this.token) {
      opciones.headers.Authorization = "Bearer " + this.token;
    }
    if (cuerpo !== undefined) {
      opciones.headers["Content-Type"] = "application/json";
      opciones.body = JSON.stringify(cuerpo);
    }

    let resp;
    try {
      resp = await fetch(this.url + ruta, opciones);
    } catch {
      // fetch solo falla así si no hubo respuesta: servicio apagado, otra dirección o CORS.
      throw new ErrorApi(0, "No se pudo conectar con el servicio. Revise que TiendaApi esté en ejecución.");
    }

    const esJson = (resp.headers.get("Content-Type") || "").includes("json");
    const datos = esJson ? await resp.json() : null;
    if (resp.ok) {
      return datos;
    }
    if (resp.status === 401 && ruta !== "/api/login") {
      this.cerrarSesion();
      document.dispatchEvent(new Event("sesion-vencida"));
    }
    throw new ErrorApi(resp.status, this.mensaje(resp.status, datos), datos?.errors ?? {});
  },

  mensaje(estado, datos) {
    if (datos?.error) return datos.error;                       // { error: "..." } del servicio
    if (datos?.errors) return "Revise los datos marcados.";      // 400 de validación
    if (estado === 401) return "Su sesión venció. Vuelva a iniciar sesión.";
    if (estado === 403) return "Su rol no tiene permiso para esta acción.";
    return "El servicio respondió con el error " + estado + ".";
  },
};
