# Lista de comprobación de seguridad – Actividad 03

Plantilla para que el equipo revise su propio sistema antes de entregar la
[Actividad 03](../../05-actividades.md#3-actividad-03). Copien la tabla al informe (anexo), marquen cada fila y
pongan la evidencia: una captura, el nombre del archivo y la línea, o la consulta SQL con su resultado.

Pruebas solo sobre la copia local del equipo y con datos ficticios.

**Equipo:** ______________________ **Negocio:** ______________________ **Fecha de la revisión:** ____________

## 1. Base de datos

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 1.1 | Todas las tablas tienen clave primaria y las relaciones están declaradas como clave foránea. | | |
| 1.2 | Los códigos, carnets o NIT que no deben repetirse tienen `UNIQUE`. | | |
| 1.3 | Precio y stock no aceptan negativos (validación en PHP y, si se puede, `CHECK`). | | |
| 1.4 | La tabla de usuarios guarda la clave en una columna `clave_hash` de 255 caracteres, nunca la clave. | | |
| 1.5 | El script SQL solo tiene datos ficticios y crea la base completa desde cero. | | |
| 1.6 | La aplicación se conecta con un usuario de la base distinto de `root` (o el README dice cómo crearlo). | | |

## 2. Contraseñas e inicio de sesión

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 2.1 | Las claves se guardan con `password_hash` y se comprueban solo con `password_verify` (nunca con `==`). | | |
| 2.2 | La consulta del ingreso es preparada (`prepare` y `execute`). | | |
| 2.3 | Solo entran usuarios activos. | | |
| 2.4 | Al ingresar se llama a `session_regenerate_id(true)`. | | |
| 2.5 | El mensaje de error es el mismo si falla el usuario o la clave. | | |
| 2.6 | El botón de salida vacía `$_SESSION`, borra la cookie y llama a `session_destroy()`. | | |
| 2.7 | Prueba: escribir `' OR '1'='1' -- ` como usuario no permite entrar. | | |

## 3. Roles y acceso a las páginas

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 3.1 | Cada página (no solo el menú) comprueba al inicio que hay sesión. | | |
| 3.2 | Cada página comprueba el rol permitido y responde 403 o redirige si no corresponde. | | |
| 3.3 | Prueba: el vendedor escribe a mano la dirección de la página de usuarios y es rechazado. | | |
| 3.4 | Prueba: el encargado de inventario no puede ver las ventas. | | |
| 3.5 | El vendedor solo ve sus propias ventas (el filtro sale de la sesión, no de un dato del formulario o de la dirección). | | |
| 3.6 | Las acciones que modifican datos (registrar, editar, eliminar) también comprueban el rol, no solo las páginas que muestran. | | |

## 4. Consultas y datos que se muestran

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 4.1 | Ninguna consulta pega variables dentro del texto SQL: todas son preparadas. | | |
| 4.2 | Los números y fechas que llegan por `$_GET` o `$_POST` se validan antes de usarlos. | | |
| 4.3 | Todo dato que se muestra en HTML pasa por `htmlspecialchars`. | | |
| 4.4 | Prueba: un cliente llamado `<b>Prueba</b>` se ve tal cual, sin negrita. | | |
| 4.5 | Los errores de la base de datos no se muestran al usuario (se registran con `error_log`). | | |

## 5. Reporte de ventas (información veraz)

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 5.1 | El reporte une las tablas con JOIN y filtra por rango de fechas y por vendedor. | | |
| 5.2 | El total del reporte coincide con una consulta hecha a mano en phpMyAdmin para el mismo rango. | | |
| 5.3 | El rango incluye todo el último día (no se pierden las ventas después de las 00:00). | | |
| 5.4 | Si hay ventas anuladas, no se suman. | | |

## 6. Repositorio

| # | Comprobación | ¿Cumple? (sí / no) | Evidencia |
|---|---|---|---|
| 6.1 | `config.php` (o `.env`) está en `.gitignore`; se sube solo `config.ejemplo.php`. | | |
| 6.2 | El historial de Git no contiene contraseñas reales. | | |
| 6.3 | El README dice cómo instalar, los usuarios de prueba de cada rol y los integrantes. | | |
| 6.4 | Hay commits de todos los integrantes. | | |

## Problemas encontrados y corrección

| # | Problema | Dónde | Cómo se corrigió | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |
| 3 | | | | |
