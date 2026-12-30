# Material de apoyo – Criterio 2

**Criterio 2 (40 % de la nota):** crea soluciones webs conectadas a gestores de base de datos mostrando información
veraz y concisa.

Sirve para la [Actividad 02](../../05-actividades.md#2-actividad-02) (10 puntos), la [Actividad 03](../../05-actividades.md#3-actividad-03) (10 puntos,
grupal) y la [Valoración 02](../../05-actividades.md#6-valoración-02) (20 puntos).

## Qué revisar

| Material | Para qué sirve |
|---|---|
| [Presentación Unidad 3 – Base de datos MySQL y seguridad](../Presentaciones/Unidad%203%20-%20Base%20de%20datos%20MySQL%20y%20seguridad.pdf) | Teoría completa: PDO, CRUD, consultas preparadas, reportes, sesiones, contraseñas y roles. |
| [Clase 10 – Base de datos MySQL, PDO y conexión desde PHP](../Clases/Clase%2010%20-%20Base%20de%20datos%20MySQL%2C%20PDO%20y%20conexi%C3%B3n%20desde%20PHP.docx) | Crear la base de datos y las tablas, y conectarse desde PHP con PDO. |
| [Clase 11 – Consultas y CRUD con PDO](../Clases/Clase%2011%20-%20Consultas%20y%20CRUD%20con%20PDO.docx) | Listar, registrar, editar y eliminar con PDO (el CRUD de la Actividad 02). |
| [Clase 12 – Consultas preparadas, relaciones (JOIN) y reportes](../Clases/Clase%2012%20-%20Consultas%20preparadas%2C%20relaciones%20%28JOIN%29%20y%20reportes.docx) | Consultas preparadas, claves foráneas, JOIN y reportes con totales. |
| [Clase 13 – Sesiones, contraseñas con hash y roles de usuario](../Clases/Clase%2013%20-%20Sesiones%2C%20contrase%C3%B1as%20con%20hash%20y%20roles%20de%20usuario.docx) | Sesiones, `password_hash` y `password_verify`, roles y páginas protegidas. |
| [Clase 14 – Práctica grupal de seguridad del sistema del proyecto](../Clases/Clase%2014%20-%20Pr%C3%A1ctica%20grupal%20de%20seguridad%20del%20sistema%20del%20proyecto.docx) | Práctica grupal: revisar la seguridad de un sistema (ensayo de la Actividad 03). |
| [Clase 15 – Valoración 02 en laboratorio (instrucciones)](../Clases/Clase%2015%20-%20Valoraci%C3%B3n%2002%20en%20laboratorio%20%28instrucciones%29.docx) | Instrucciones de la Valoración 02. |
| [Guía 4 – CRUD con PHP, PDO y MariaDB paso a paso](../guias/Gu%C3%ADa%204%20-%20CRUD%20con%20PHP%2C%20PDO%20y%20MariaDB%20paso%20a%20paso.pdf) | CRUD completo con PDO y MariaDB, paso a paso. |
| [Guía 5 – Inicio de sesión seguro con roles y prueba contra inyección SQL y XSS](../guias/Gu%C3%ADa%205%20-%20Inicio%20de%20sesi%C3%B3n%20seguro%20con%20roles%20y%20prueba%20contra%20inyecci%C3%B3n%20SQL%20y%20XSS.pdf) | Inicio de sesión seguro con roles y cómo probar que resiste la inyección SQL y el XSS. |
| [Guía 2 – Publicar el proyecto PHP en GitHub sin exponer contraseñas](../guias/Gu%C3%ADa%202%20-%20Publicar%20el%20proyecto%20PHP%20en%20GitHub%20sin%20exponer%20contrase%C3%B1as.pdf) | Subir el proyecto sin exponer la contraseña de la base de datos (`config.php` fuera del repositorio). |
| [Práctica – Base de datos de un pequeño negocio](../Pr%C3%A1ctica%20-%20Base%20de%20datos%20de%20un%20peque%C3%B1o%20negocio/README.md) | Seis casos con su base de datos: consultas preparadas, reportes con JOIN y revisión de una página PHP vulnerable. |
| [Laboratorio de Login Seguro (simulador)](../simulador/index.html) | Ver en el navegador cómo viaja el dato hasta la base, con y sin consulta preparada y `password_hash`. Descárguelo y ábralo como archivo. |
| [**Lista de comprobación de seguridad – Actividad 03**](Lista%20de%20comprobaci%C3%B3n%20de%20seguridad%20-%20Actividad%2003.md) | Plantilla para revisar el sistema del equipo antes de entregar; se pega como anexo del informe. |
| [CRUD en PHP y MySQL con POO, PDO y AJAX](https://www.youtube.com/playlist?list=PLH_tVOsiVGzl-l_yDiedZyOKZSUayupki) (Carlos Alfaro, video) | El CRUD paso a paso, con POO y PDO. |
| [PDO en el manual de PHP](https://www.php.net/manual/es/book.pdo.php) | Conexión, `prepare`, `execute` y manejo de errores. |
| [`password_hash`](https://www.php.net/manual/es/function.password-hash.php) y [sesiones](https://www.php.net/manual/es/book.session.php) | Referencia oficial de contraseñas y sesiones. |
| [OWASP Top 10](https://owasp.org/Top10/es/) y [prevención de inyección SQL](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html) | Los riesgos de seguridad web más comunes y cómo evitarlos. |

Las grabaciones de la parte práctica de cada clase están en el [canal de Teams de la materia](https://teams.cloud.microsoft/l/channel/19%3AXEeafkwL7Yf-nfqAUE52JWGPTLm9QLkFPIdAdl1xQRc1%40thread.tacv2/General?groupId=e028a0af-c5d3-453f-a584-65b128d57f4a&tenantId=cf263038-f11c-49d2-9183-556a34b747e2) (ingrese con su cuenta institucional).

## Lista de comprobación antes de entregar la Actividad 02

- [ ] Script SQL que crea la tabla `productos` (código único, nombre, categoría, precio, stock, vencimiento opcional) e inserta al menos 10 productos.
- [ ] Clase de conexión con PDO que lee los datos de un archivo de configuración y maneja los errores con excepciones.
- [ ] Listar, registrar, editar y eliminar (con confirmación) funcionando.
- [ ] Búsqueda por código o nombre.
- [ ] Consultas preparadas en todas las operaciones y validación en el servidor (obligatorios, código repetido, precio y stock no negativos).
- [ ] Subtotal por producto, valor total del inventario y total de productos en el listado.
- [ ] Repositorio público con el script SQL, un `config.ejemplo.php` (sin contraseñas reales) y README.
- [ ] Informe PDF en APA 7 con la estructura de la tabla, código, capturas y enlace.

## Lista de comprobación antes de entregar la Actividad 03 (grupal)

Use la [lista de comprobación de seguridad](Lista%20de%20comprobaci%C3%B3n%20de%20seguridad%20-%20Actividad%2003.md): cada fila
debe tener su evidencia (captura o consulta). Lo mínimo:

- [ ] Diagrama y script SQL con clientes, productos (o servicios), ventas, detalle_venta, usuarios y roles, relacionados por claves foráneas.
- [ ] Inicio de sesión con `password_hash`/`password_verify`, `session_regenerate_id` y botón de salida.
- [ ] Tres roles (administrador, vendedor, inventario) controlados en cada página, aunque se escriba la dirección a mano.
- [ ] Reporte de ventas por fechas y vendedor con JOIN, que coincide con la base (sin ventas anuladas, si las hay).
- [ ] Consultas preparadas en todo el sistema y `htmlspecialchars` en todo lo que se muestra.
- [ ] README con instalación, usuarios de prueba de cada rol y nombres; commits de todos los integrantes.

## Cómo prepararse para la Valoración 02 (lunes 25 de enero)

Es práctica, individual y en el laboratorio, con un caso distinto por estudiante (dos tablas relacionadas, dos roles
y un reporte). Para llegar preparado:

1. Practique armar desde cero el script SQL de dos tablas relacionadas y una de usuarios, con datos de prueba.
2. Tenga a mano su clase de conexión PDO y su función para exigir sesión y rol: reutilizarlas ahorra tiempo.
3. Genere el hash de las claves de prueba con `password_hash` (por ejemplo, con un pequeño script PHP) antes de insertarlas.
4. Compruebe que el reporte da los mismos totales que una consulta hecha a mano en phpMyAdmin.
5. Ensaye la defensa: cómo evita la inyección SQL, cómo se guarda la clave y qué pasa si otro rol escribe la dirección.
