# 5. Actividades, valoraciones y entregable final

Cuatro actividades, dos valoraciones y un entregable final. Los puntos
cierran con el peso de cada criterio. Todas las tareas trabajan sobre el proyecto formativo: «Implementar una
aplicación web segura con base de datos para gestionar productos y ventas en pequeños negocios de Santa Cruz».

| # | Actividad | Modalidad | Criterio de la plataforma | Puntos | Entrega |
|---|---|---|---|---|---|
| 1 | Actividad 01 – POO en PHP | Individual | 1. POO en PHP | 10 | Mié 13 ene 2027, 23:59 |
| 2 | Actividad 02 – CRUD con PHP y MySQL | Individual | 2. Web con base de datos | 10 | Mié 20 ene 2027, 23:59 |
| 3 | Actividad 03 – Base de datos y seguridad del sistema | Grupal (2 a 4) | 2. Web con base de datos | 10 | Sáb 23 ene 2027, 23:59 |
| 4 | Actividad 04 – Investigación IMRyD | Individual | 3. Servicios web y AJAX | 15 | Vie 29 ene 2027, 23:59 |
| 5 | Valoración 01 | Individual, en laboratorio | 1. POO en PHP | 20 | Jue 14 ene 2027, 19:00–22:00 |
| 6 | Valoración 02 | Individual, en laboratorio | 2. Web con base de datos | 20 | Lun 25 ene 2027, 19:00–22:00 |
| 7 | Entregable final | Grupal (2 a 4) | 3. Servicios web y AJAX | 15 | Lun 1 feb 2027, presentación en clase |

Totales por criterio: 1 POO en PHP = 10 + 20 = 30; 2 Web con base de datos = 10 + 10 + 20 = 40;
3 Servicios web y AJAX = 15 + 15 = 30. Total 100.

Títulos exactos de las tareas en Moodle (son la primera línea de cada bloque de abajo):

- Actividad diagnóstica (individual) sin puntaje: no suma a la nota de la asignatura
- 1. Actividad 01 (individual) 10 puntos asignados al criterio de verificación 1
- 2. Actividad 02 (individual) 10 puntos asignados al criterio de verificación 2
- 3. Actividad 03 (grupal) 10 puntos asignados al criterio de verificación 2
- 4. Actividad 04 (individual) 15 puntos asignados al criterio de verificación 3
- 5. Valoración 01 (individual) 20 puntos asignados al criterio de verificación 1
- 6. Valoración 02 (individual) 20 puntos asignados al criterio de verificación 2
- 7. Entregable final (grupal) 15 puntos asignados al criterio de verificación 3

Decisiones del docente que siguen como propuesta (confirmar antes de publicar):

- **Entregas tardías:** solo con justificación presentada antes del plazo; si se acepta, se descuenta 10 % con un día
  de atraso y 20 % con dos días o más (la misma política del curso anterior). No se escribió en las fichas: va en
  `docs/03-normas.md`.
- **Uso de inteligencia artificial:** permitida si el estudiante la declara en la entrega y puede explicar y
  modificar lo que entrega; la copia anula la nota. Tampoco va en las fichas, salvo la declaración en el informe.
- **Tamaño de los equipos:** de 2 a 4 estudiantes (Actividad 03 y Entregable final); el mismo equipo en las dos.
- **Feriado:** el viernes 22 de enero de 2027 no hay clase (confirmado el 30/12/2026); por eso la Actividad 03 vence
  el sábado 23.
- **Laboratorio de las valoraciones:** se informa en clase (decisión del docente, 30/12/2026).
- **Casos distintos por estudiante en las valoraciones:** hay que preparar al menos tantos casos como estudiantes
  (o variantes de un mismo caso con datos y reglas distintas) y una hoja impresa por caso.
- **Entregable final:** todos los equipos se presentan el lunes 1 de febrero, último día de clase; si el grupo es
  grande, conviene pedir el archivo antes (propuesta: hasta las 19:00 de ese día) y fijar 10 minutos por equipo.
- El reparto de puntos dentro de cada rúbrica es propuesta (detalle en `docs/08-rubricas.md`).
- Reemplazar los nombres de las carpetas de material de apoyo por los reales y cargar cada rúbrica a mano en Moodle.

## 1. Actividad 01

_Actividad 01 (individual) 10 puntos asignados al criterio de verificación 1_

**Consigna**

De forma individual, programe en PHP 8, con programación orientada a objetos, el núcleo del sistema de ventas de un pequeño negocio, que es la base del proyecto formativo:

1. Cree la clase Persona (nombre, carnet de identidad, teléfono) y, a partir de ella, las clases Cliente (NIT, correo) y Empleado (cargo, usuario), usando herencia.
2. Cree la clase Producto (código, nombre, precio, stock) y la clase Venta, que relaciona un cliente y un empleado con los productos vendidos e incluye fecha, cantidades y total.
3. Encapsule los atributos (privados o protegidos) y valide los datos en el constructor o en los métodos: si un dato no es válido (por ejemplo, carnet vacío, precio negativo o cantidad mayor al stock), lance una excepción con un mensaje claro.
4. Cree la clase Negocio, que guarda las ventas en un arreglo y tiene métodos para registrar una venta (descontando el stock), buscar las ventas de un cliente por carnet y calcular el total vendido en el día.
5. Escriba una página index.php que cree al menos 3 clientes, 2 empleados, 5 productos y 5 ventas, muestre el listado de ventas en una tabla HTML usando una plantilla (template) separada y capture con try/catch al menos un caso de dato inválido.
6. Organice el código en un archivo por clase y cárguelos con require_once o con spl_autoload_register.

**Puntaje y criterio de verificación**

10 puntos, asignados al criterio: "Aplica la POO en la creación de una pequeña aplicación en base a el lenguaje de programación PHP".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 1"](material/Material%20de%20apoyo%20-%20Criterio%201/README.md).

Carpetas "1. Texto guía" y "2. Presentaciones de la asignatura" de la sección Planeación (clases 6, 7 y 8: clases, objetos, herencia, excepciones y templates).

**Eje Transversal**

Tecnologías emergentes y adaptabilidad digital.

**ODS Vinculado**

- **ODS 9:** Industria, innovación e infraestructura.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Diseño de las clases: herencia, encapsulamiento y relaciones (28 puntos).
- Aplicación funcionando: registro, búsqueda, total y listado con plantilla (40 puntos).
- Validación con excepciones y código limpio y reutilizable (20 puntos).
- Informe en formato APA 7 (12 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace a su repositorio público de GitHub con el código y un archivo README que explique qué hace el programa y cómo ejecutarlo, pegado en el texto de la entrega.
2. Un archivo PDF en formato APA 7, nombrado nombre.apellido.pdf, con el diagrama de clases, el código de las clases principales, capturas de la página funcionando (incluido el mensaje de un dato inválido) y el mismo enlace al repositorio. Si usó inteligencia artificial, declárelo en el informe.

**Fecha de entrega**

Miércoles 13 de enero de 2027, hasta las 23:59.

**Investigación**

- **No aplica:** es una actividad práctica.

## 2. Actividad 02

_Actividad 02 (individual) 10 puntos asignados al criterio de verificación 2_

**Consigna**

De forma individual, lleve el registro de productos del negocio a una base de datos MySQL o MariaDB y constrúyale un CRUD web en PHP:

1. Cree la base de datos y la tabla productos (id, código único, nombre, categoría, precio, stock, fecha de vencimiento opcional) con un script SQL que también inserte al menos 10 productos de prueba.
2. Escriba una clase de conexión con PDO que lea los datos de acceso desde un archivo de configuración y maneje los errores de conexión con excepciones.
3. Programe las cuatro operaciones: listar, registrar, editar y eliminar productos (con confirmación antes de eliminar).
4. Agregue una búsqueda por código o por nombre.
5. Use consultas preparadas en todas las operaciones y valide en el servidor los datos recibidos (campos obligatorios, código repetido, precio y stock no negativos), mostrando mensajes claros al usuario.
6. Muestre en el listado el subtotal de cada producto (precio por stock), el valor total del inventario y el total de productos registrados.

**Puntaje y criterio de verificación**

10 puntos, asignados al criterio: "Crea soluciones webs conectadas a gestores función a base de datos mostrando información veraz y concisa".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 2"](material/Material%20de%20apoyo%20-%20Criterio%202/README.md).

Carpetas "1. Texto guía" y "2. Presentaciones de la asignatura" de la sección Planeación (clases 10, 11 y 12: MySQL, PDO, CRUD y consultas preparadas).

**Eje Transversal**

Tecnologías emergentes y adaptabilidad digital.

**ODS Vinculado**

- **ODS 8:** Trabajo decente y crecimiento económico.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Base de datos y script SQL (20 puntos).
- CRUD funcionando con PDO (40 puntos).
- Consultas preparadas, validación y mensajes al usuario (28 puntos).
- Informe en formato APA 7 (12 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace a su repositorio público de GitHub con el código, el script SQL y un README que explique cómo instalarlo y ejecutarlo, pegado en el texto de la entrega. No suba contraseñas reales: deje un archivo de configuración de ejemplo.
2. Un archivo PDF en formato APA 7, nombrado nombre.apellido.pdf, con la estructura de la tabla, el código de la conexión y de una operación, capturas de las cuatro operaciones, de la búsqueda y de un mensaje de validación, y el mismo enlace al repositorio. Si usó inteligencia artificial, declárelo en el informe.

**Fecha de entrega**

Miércoles 20 de enero de 2027, hasta las 23:59.

**Investigación**

- **No aplica:** es una actividad práctica.

## 3. Actividad 03

_Actividad 03 (grupal) 10 puntos asignados al criterio de verificación 2_

**Consigna**

En equipos de 2 a 4 estudiantes (el mismo equipo del entregable final), construyan la base de datos completa y la seguridad del sistema del negocio que eligió el equipo:

1. Diseñen el modelo de la base de datos con al menos estas tablas relacionadas por claves foráneas: clientes, productos (o servicios), ventas, detalle_venta, usuarios y roles. Entreguen el diagrama y el script SQL con datos de prueba.
2. Programen el inicio de sesión: las contraseñas se guardan con password_hash y se verifican con password_verify; la sesión se inicia con session_start, se regenera el identificador al entrar y se cierra con un botón de salida.
3. Definan tres roles y restrinjan cada página según el rol: el administrador gestiona usuarios y productos; el vendedor registra clientes y ventas y solo ve sus propias ventas; el encargado de inventario actualiza el stock y no ve las ventas. Si alguien entra a una página sin permiso, el sistema lo rechaza aunque escriba la dirección a mano.
4. Programen un reporte de ventas por rango de fechas y por vendedor (consulta con JOIN), con el número de ventas y el monto vendido, que coincida con los datos de la base.
5. Usen consultas preparadas en todo el sistema y escapen los datos que muestran en pantalla (htmlspecialchars).

**Puntaje y criterio de verificación**

10 puntos, asignados al criterio: "Crea soluciones webs conectadas a gestores función a base de datos mostrando información veraz y concisa".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 2"](material/Material%20de%20apoyo%20-%20Criterio%202/README.md).

Carpetas "1. Texto guía" y "2. Presentaciones de la asignatura" de la sección Planeación (clases 12, 13 y 14: relaciones, reportes, sesiones, contraseñas y roles).

**Eje Transversal**

Ética y ciudadanía global (protección de los datos personales de los clientes).

**ODS Vinculado**

- **ODS 8:** Trabajo decente y crecimiento económico.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Modelo de base de datos relacional y script SQL (20 puntos).
- Inicio de sesión seguro con contraseñas cifradas y sesiones (28 puntos).
- Restricción de páginas y datos según el rol (28 puntos).
- Reporte con información veraz y concisa (12 puntos).
- Informe en formato APA 7 y repositorio (12 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace al repositorio público de GitHub del equipo, con el código, el script SQL, un README (instalación, usuarios de prueba de cada rol y nombres de los integrantes) y commits de todos los integrantes, pegado en el texto de la entrega. No suban contraseñas reales.
2. Un archivo PDF en formato APA 7 por equipo, con los nombres de los integrantes, el diagrama de la base de datos, la explicación de la seguridad (cómo se guardan las contraseñas y cómo se controla cada rol), capturas del sistema con cada rol y del reporte, y el enlace al repositorio. Cada integrante sube el mismo archivo nombrado nombre.apellido.pdf. Si usaron inteligencia artificial, declárenlo en el informe.

**Fecha de entrega**

Sábado 23 de enero de 2027, hasta las 23:59.

**Investigación**

- **No aplica:** es una actividad práctica.

## 4. Actividad 04

_Actividad 04 (individual) 15 puntos asignados al criterio de verificación 3_

**Consigna**

De forma individual, realice un trabajo de investigación breve (4 a 6 páginas) que responda a la pregunta: ¿cómo usan los servicios web y AJAX los sistemas de las organizaciones de Santa Cruz para intercambiar y mostrar información?

1. Revise al menos cinco fuentes confiables (libros, artículos o documentación oficial) sobre servicios web REST y SOAP, los formatos JSON y XML, y la técnica AJAX.
2. Analice dos sistemas web en uso de organizaciones de nuestro medio (por ejemplo, un centro de salud, un banco, una universidad o un comercio): con las herramientas de desarrollo del navegador (pestaña Red), registre qué peticiones hace la página sin recargarse, a qué dirección, con qué método y en qué formato llegan los datos. No ingrese a zonas privadas ni use datos de otras personas.
3. Consulte a una persona que trabaje en desarrollo de software en una organización local, mediante una entrevista corta o un cuestionario, sobre qué servicios web usa o publica su organización y qué cuidados de seguridad aplica.
4. Compare lo que dicen las fuentes con lo que encontró en la práctica y proponga qué servicio web necesitaría el sistema del negocio de su equipo.
5. Redacte el trabajo con la estructura IMRyD: Introducción, Método, Resultados y Discusión.

**Puntaje y criterio de verificación**

15 puntos, asignados al criterio: "Implementa servicios web en concordancia a la tecnología AJAX para descargar información".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 3"](material/Material%20de%20apoyo%20-%20Criterio%203/README.md).

Carpetas "3. Bibliografía de apoyo para la asignatura" y "6. Investigaciones Científicas y Académicas por Facultad" de la sección Planeación.

**Eje Transversal**

Investigación y pensamiento crítico.

**ODS Vinculado**

- **ODS 9:** Industria, innovación e infraestructura.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Introducción y pregunta de investigación (20 puntos).
- Método: fuentes, sistemas analizados y consulta realizada (20 puntos).
- Resultados presentados con claridad (28 puntos).
- Discusión, conclusiones propias y propuesta para el negocio (20 puntos).
- Citas y referencias en formato APA 7 (12 puntos).

**Formato de entrega**

Un archivo PDF en formato APA 7 con estructura IMRyD, nombrado nombre.apellido.pdf, con el instrumento de la consulta en un anexo. Si usó inteligencia artificial, declárelo en el método.

**Fecha de entrega**

Viernes 29 de enero de 2027, hasta las 23:59.

**Investigación**

Sí: trabajo de investigación en formato IMRyD.

## 5. Valoración 01

_Valoración 01 (individual) 20 puntos asignados al criterio de verificación 1_

**Consigna**

Evaluación práctica individual en el laboratorio, durante la clase. Al inicio, el docente entregará a cada estudiante una hoja impresa con un caso distinto (por ejemplo: una librería, una veterinaria, un gimnasio o un taller mecánico). Con PHP 8 y programación orientada a objetos, sin base de datos:

1. Cree las clases que pide el caso, con herencia y atributos encapsulados.
2. Programe un formulario que registre los datos del caso y un listado que los muestre, guardando los objetos en la sesión.
3. Programe el cálculo que pide la hoja (por ejemplo, un total, un descuento o un promedio) como método de una clase.
4. Valide los datos con excepciones y muestre mensajes claros al usuario sin perder lo escrito.
5. Publique su proyecto en un repositorio público de GitHub con un README que diga qué hace, cómo ejecutarlo y una captura.
6. Explique su código al docente en una defensa oral corta (unos 5 minutos) y haga en vivo el cambio que se le pida.

**Puntaje y criterio de verificación**

20 puntos, asignados al criterio: "Aplica la POO en la creación de una pequeña aplicación en base a el lenguaje de programación PHP".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 1"](material/Material%20de%20apoyo%20-%20Criterio%201/README.md).

Documento adjunto en esta tarea: "Ejemplo de entrega - Valoración 01", que muestra la forma del repositorio y del documento que debe entregar, con un caso distinto.

**Eje Transversal**

Tecnologías emergentes y adaptabilidad digital.

**ODS Vinculado**

- **ODS 4:** Educación de calidad.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Diseño de las clases según el caso: herencia y encapsulamiento (28 puntos).
- Aplicación funcionando: formulario, listado, cálculo y validación con excepciones (40 puntos).
- Repositorio público con README (12 puntos).
- Defensa oral y cambio en vivo (20 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace a su repositorio público de GitHub con el proyecto, pegado en el texto de la entrega.
2. Un archivo PDF corto adjunto, en formato APA 7, nombrado nombre.apellido.pdf, con el caso recibido, el diagrama de clases, capturas del formulario, de un mensaje de error y del listado con el cálculo, y el mismo enlace al repositorio.

Además, entregue al docente la hoja del caso impresa con su nombre.

**Fecha de entrega**

Jueves 14 de enero de 2027, durante la clase (19:00 a 22:00).

**Investigación**

- **No aplica:** es una evaluación práctica.

## 6. Valoración 02

_Valoración 02 (individual) 20 puntos asignados al criterio de verificación 2_

**Consigna**

Evaluación práctica individual en el laboratorio, durante la clase. Al inicio, el docente entregará a cada estudiante una hoja impresa con un caso distinto (un negocio u organización pequeña con dos tablas relacionadas, dos roles de usuario y un reporte). Con PHP 8, PDO y MySQL o MariaDB:

1. Cree la base de datos del caso con sus dos tablas relacionadas y una tabla de usuarios, en un script SQL con datos de prueba.
2. Programe el CRUD de la tabla principal (listar, registrar, editar y eliminar) con consultas preparadas y validación en el servidor.
3. Programe el inicio de sesión con contraseñas guardadas con password_hash y restrinja el acceso según los dos roles de la hoja (por ejemplo, un rol solo consulta y el otro también modifica).
4. Programe el reporte que pide la hoja, con una consulta que una las dos tablas y muestre totales correctos.
5. Publique su proyecto en un repositorio público de GitHub con el script SQL y un README que diga qué hace, cómo instalarlo y los usuarios de prueba.
6. Explique su código al docente en una defensa oral corta (unos 5 minutos) y haga en vivo el cambio que se le pida.

**Puntaje y criterio de verificación**

20 puntos, asignados al criterio: "Crea soluciones webs conectadas a gestores función a base de datos mostrando información veraz y concisa".

**Material de apoyo**

- **Carpeta:** ["Material de apoyo - Criterio 2"](material/Material%20de%20apoyo%20-%20Criterio%202/README.md).

Documento adjunto en esta tarea: "Ejemplo de entrega - Valoración 02", que muestra la forma del repositorio y del documento que debe entregar, con un caso distinto.

**Eje Transversal**

Ética y ciudadanía global (seguridad y restricción de acceso a los datos).

**ODS Vinculado**

- **ODS 9:** Industria, innovación e infraestructura.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Base de datos del caso y reporte (20 puntos).
- CRUD con PDO, consultas preparadas y validación (32 puntos).
- Inicio de sesión y restricción de usuarios por rol (28 puntos).
- Repositorio público con README y script SQL (8 puntos).
- Defensa oral y cambio en vivo (12 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace a su repositorio público de GitHub con el proyecto, pegado en el texto de la entrega.
2. Un archivo PDF corto adjunto, en formato APA 7, nombrado nombre.apellido.pdf, con el caso recibido, la estructura de las tablas, capturas del CRUD, del ingreso con cada rol, de un acceso rechazado y del reporte, y el mismo enlace al repositorio.

Además, entregue al docente la hoja del caso impresa con su nombre.

**Fecha de entrega**

Lunes 25 de enero de 2027, durante la clase (19:00 a 22:00).

**Investigación**

- **No aplica:** es una evaluación práctica.

## 7. Entregable final

_Entregable final (grupal) 15 puntos asignados al criterio de verificación 3_

**Consigna**

En equipos de 2 a 4 estudiantes (el mismo equipo de la Actividad 03), entreguen y defiendan el proyecto formativo de la asignatura: una aplicación web segura con base de datos para gestionar productos y ventas en pequeños negocios de Santa Cruz.

1. Publiquen un servicio web REST en ASP.NET Core Web API (C#), conectado a la misma base de datos, que devuelva y reciba datos en formato JSON para los productos (listar, consultar uno, registrar, modificar y eliminar), con los códigos de respuesta HTTP adecuados, protegido con un token (JWT) que se obtiene al iniciar sesión y que acepte solo peticiones del sitio PHP (CORS).
2. Consuman ese servicio desde las páginas PHP con AJAX (fetch o XMLHttpRequest): el CRUD de productos debe funcionar sin recargar la página.
3. Agreguen al menos dos funciones AJAX más: la validación en el momento de un dato (por ejemplo, código de producto o carnet ya registrado) y el autocompletado del producto al registrar una venta.
4. Mantengan la base de datos, el inicio de sesión y los roles de la Actividad 03: el servicio web también debe respetar lo que cada rol puede hacer (el rol viaja en el token).
5. Presenten el proyecto en clase con una demostración en vivo. Cada integrante debe poder explicar y modificar cualquier parte del sistema.
6. Usen la inteligencia artificial como apoyo complementario (revisar código, generar datos de prueba ficticios, documentar) y declaren en el README qué herramienta usaron, para qué y qué corrigieron de lo que propuso.

**Puntaje y criterio de verificación**

15 puntos, asignados al criterio: "Implementa servicios web en concordancia a la tecnología AJAX para descargar información".

**Material de apoyo**

- **Carpeta:** ["Proyecto Formativo"](material/Proyecto%20Formativo/README.md).
- **Carpeta:** ["Material de apoyo - Criterio 3"](material/Material%20de%20apoyo%20-%20Criterio%203/README.md).

**Eje Transversal**

Emprendedurismo responsable.

**ODS Vinculado**

- **ODS 8:** Trabajo decente y crecimiento económico.

Rúbrica (instanciada en esta tarea; se califica sobre 100 y la nota se convierte al puntaje de la tarea; cada criterio tiene cuatro niveles: inicial, en desarrollo, logrado y destacado)

- Servicio web REST en ASP.NET Core con JSON (28 puntos).
- CRUD de productos con AJAX, sin recargar la página (32 puntos).
- Validación y autocompletado con AJAX (12 puntos).
- Defensa individual y demostración en vivo (16 puntos).
- Informe del proyecto formativo en formato APA 7 y repositorio (12 puntos).

**Formato de entrega**

Dos cosas, en esta misma tarea:

1. El enlace al repositorio público de GitHub del equipo, con el código, el script SQL, un README (instalación, usuarios de prueba, cómo ejecutar el servicio con dotnet run, lista de servicios del API con un ejemplo de petición y respuesta) y commits de todos los integrantes, pegado en el texto de la entrega.
2. Un archivo PDF en formato APA 7 con la estructura del proyecto formativo (introducción, problema del contexto, objetivos, diseño, desarrollo, pruebas del servicio web, conclusiones y anexos), que cada integrante sube nombrado nombre.apellido.pdf. Si usaron inteligencia artificial, declárenlo en el informe.

**Fecha de entrega**

Lunes 1 de febrero de 2027, hasta las 19:00. Presentación y defensa en clase ese mismo día.

**Investigación**

- **No aplica:** es un proyecto de desarrollo.
