# 4. PROYECTO SOCIOFORMATIVO: TECNOLOGÍA WEB II

- **Carrera:** Ingeniería de Sistemas
- **Grupo:** Presencial/Noche/467F3A2
- **Periodo:** 2026 / 2 / 6 (del 4 de enero al 1 de febrero de 2027)
- **Docente:** David Serrudo Terrazas

## TÍTULO DEL PROYECTO

Implementar una aplicación web segura con base de datos para gestionar productos y ventas en pequeños negocios de Santa Cruz

## PROBLEMA DEL CONTEXTO

En Santa Cruz, minimercados, farmacias, clínicas, ferreterías y otros pequeños negocios registran sus clientes, productos y ventas en cuadernos o planillas sueltas. El encargado no sabe cuánto stock tiene ni cuánto vendió, se pierden registros y los datos de los clientes quedan al alcance de cualquiera. Esto provoca faltantes, errores de cobro y pérdida de información. Se necesita una aplicación web segura, construida con apoyo de inteligencia artificial, que centralice el registro y controle quién accede a cada dato.

## OBJETIVO GENERAL

El objetivo principal del proyecto es que los estudiantes implementen, en PHP con base de datos MySQL, una aplicación web segura para un pequeño negocio de Santa Cruz, que gestione clientes, productos o servicios y ventas, aplicando la programación orientada a objetos, restringiendo el acceso a los datos según el tipo de usuario y ofreciendo servicios web en ASP.NET Core consumidos con AJAX, con la inteligencia artificial como apoyo complementario en el desarrollo.

## INSTRUCCIONES

1. Selección del Negocio y Relevamiento
   - Elegir un pequeño negocio de Santa Cruz (minimercado, farmacia, clínica, ferretería, librería, veterinaria u otro similar), real o de un caso planteado por el equipo, y relevar cómo registra hoy a sus clientes, productos o servicios y ventas.
   - El sistema debe contemplar al menos cuatro tablas relacionadas (por ejemplo: clientes, productos, ventas y detalle de venta) y tres tipos de usuario con permisos distintos: administrador, vendedor o cajero y encargado de inventario.
   - El trabajo se realiza en equipos de 2 a 4 estudiantes; el negocio y el equipo se aprueban con el docente en la primera semana.
   - Se trabaja solo con datos ficticios: nunca se cargan datos reales de clientes.

2. Entorno de Trabajo
   - Instalar un servidor web local con PHP 8 y MySQL o MariaDB (por ejemplo, XAMPP o Laragon) y, para los servicios web, el SDK de .NET 10 (ASP.NET Core).
   - Organizar el proyecto en carpetas, reutilizando código con include y require y separando la presentación (templates) de la lógica.
   - Mantener el código en un repositorio de GitHub con aportes de todos los integrantes y un README que explique cómo instalarlo.

3. Programación Orientada a Objetos
   - Modelar el negocio con clases en PHP (por ejemplo: Cliente, Producto, Venta y Usuario), con propiedades, constructores y métodos.
   - Validar los datos de los formularios (GET y POST) y manejar los errores con excepciones, mostrando mensajes claros al usuario.
   - Permitir adjuntar al menos un archivo (por ejemplo, la imagen de un producto o una factura escaneada) usando la recepción de archivos de PHP.

4. Base de Datos y Gestión de la Información
   - Diseñar y crear la base de datos del negocio, con claves primarias, claves foráneas y restricciones.
   - Conectar la aplicación a la base de datos con PDO y programar el registro, consulta, modificación y eliminación de clientes, productos y ventas usando consultas preparadas.
   - Generar al menos dos reportes con información veraz: las ventas por rango de fechas y vendedor, y los productos con stock bajo.

5. Seguridad y Usuarios
   - Implementar el inicio de sesión con contraseñas cifradas (password_hash) y sesiones de PHP.
   - Restringir cada pantalla y cada operación según el rol del usuario.
   - Proteger la aplicación contra inyección SQL y contra la inserción de código en las páginas (XSS).

6. Servicios Web y AJAX
   - Crear un servicio web REST en ASP.NET Core Web API (C#) conectado a la misma base de datos, que entregue y reciba datos en formato JSON (por ejemplo, buscar productos y registrar ventas).
   - Proteger el servicio con un token (JWT) que se obtiene al iniciar sesión y que lleva el rol del usuario, y permitir solo las peticiones del sitio PHP (CORS).
   - Consumir el servicio desde las páginas PHP con AJAX (fetch): validación de formularios, autocompletar el producto al registrar una venta y una grilla de ventas que se actualice sin recargar la página.
   - Completar al menos un CRUD que funcione enteramente con AJAX y el servicio web.

7. Uso de la Inteligencia Artificial
   - Usar asistentes de inteligencia artificial como apoyo complementario: aclarar dudas, sugerir y revisar código, generar datos de prueba ficticios y mejorar la documentación.
   - Declarar en el README y en el informe qué herramientas de IA se usaron, para qué y qué se corrigió de lo que propusieron.
   - La IA no reemplaza el trabajo del equipo: cada integrante debe poder explicar y modificar el código; lo que no se pueda explicar no se califica.
   - No entregar a la IA datos reales de clientes ni contraseñas.

8. Pruebas
   - Cargar datos de prueba suficientes para demostrar todas las funciones.
   - Probar cada rol de usuario y cada servicio web, registrando los errores encontrados y su corrección.

9. Presentación y Defensa
   - Realizar una presentación del proyecto donde se explique el problema del negocio, la base de datos, la seguridad aplicada y los servicios web.
   - Demostrar el sistema funcionando y justificar cómo resuelve el problema planteado.
   - Cada integrante debe poder explicar y modificar en vivo cualquier parte del código.

10. Documentación
   - Crear un manual de usuario breve que explique las funciones del sistema para cada rol.
   - Incluir un documento técnico con el modelo de la base de datos, el diagrama de clases, los roles y permisos, los servicios web (direcciones, datos que reciben y devuelven) y las herramientas utilizadas.

## CRONOGRAMA

Semana 1 (4 al 8 de enero)

Actividades: Presentación y conformación de equipos. Selección del negocio y relevamiento. Servidor web, PHP básico, funciones y formularios.

- **Entrega:** Actividad diagnóstica (4 de enero, en clase)

Semana 2 (11 al 15 de enero)

- **Actividades:** Clases del negocio con POO, excepciones y templates. Diseño de la base de datos y conexión con PDO.
- **Entrega:** Actividad 01 (13 de enero) y Valoración 01 (14 de enero)

Semana 3 (18 al 21 de enero; el 22 es feriado)

- **Actividades:** CRUD con consultas preparadas y reportes. Inicio de sesión, contraseñas cifradas y roles en el sistema del proyecto.
- **Entrega:** Actividad 02 (20 de enero) y Actividad 03 (23 de enero)

Semana 4 (25 al 29 de enero)

Actividades: Servicio web REST en ASP.NET Core con JSON, token y CORS. AJAX desde PHP: validación, autocompletar, grilla y CRUD. Pruebas y documentación.

- **Entrega:** Valoración 02 (25 de enero) y Actividad 04 (29 de enero)

Semana 5 (1 de febrero)

- **Actividades:** Presentación y defensa del proyecto.
- **Entrega:** Entregable final (1 de febrero)

## EVALUACIÓN

El proyecto se valora a lo largo del módulo con los criterios de verificación de la asignatura:

Criterio 1 – POO en PHP (30 %): pequeña aplicación creada con programación orientada a objetos en PHP. Actividad 01 (10 puntos) y Valoración 01 (20 puntos).

Criterio 2 – Soluciones web con base de datos (40 %): aplicación conectada a la base de datos que muestra información veraz y concisa, con seguridad y restricción de usuarios. Actividad 02 (10 puntos), Actividad 03 (10 puntos, la base de datos y la seguridad del sistema del proyecto) y Valoración 02 (20 puntos).

Criterio 3 – Servicios web y AJAX (30 %): servicios web consumidos con AJAX para descargar información. Actividad 04 (15 puntos, investigación) y Entregable final (15 puntos, el sistema del negocio con servicios web en ASP.NET Core y CRUD con AJAX, más el informe).

En todos los criterios se considera la defensa individual: cada estudiante es valorado por lo que puede explicar y demostrar de su proyecto.

## FORMATO DE ENTREGA

El proyecto debe ser entregado como un archivo PDF con el siguiente contenido:

1. Introducción
- Descripción del negocio y del problema que el sistema busca resolver.

2. Objetivos
- Objetivo general del proyecto.
- Objetivos específicos de la base de datos, la seguridad y los servicios web.

3. Diseño
- Modelo de la base de datos y diagrama de clases.
- Roles de usuario y permisos de cada uno.
- Servicios web: dirección, método, datos que reciben y datos que devuelven.

4. Desarrollo
- Herramientas utilizadas, incluidas las de inteligencia artificial y para qué se usaron.
- Descripción de las funciones implementadas y de las medidas de seguridad.
- Pruebas realizadas y errores corregidos.

5. Conclusiones
- Reflexión sobre el aporte del sistema al negocio.
- Análisis de cómo el sistema responde a los objetivos iniciales.

6. Referencias
- Fuentes consultadas, en formato APA 7.ª edición.

7. Anexos
- Capturas del sistema final.
- Fragmentos de código relevantes.
- Dirección del repositorio de GitHub.

Nombres y Apellidos del estudiante: El archivo PDF debe ser nombrado siguiendo el formato nombre.apellido, por ejemplo: david.serrudo.pdf. En los trabajos en equipo, cada integrante sube el mismo informe con su nombre.

También disponible en PDF: [Proyecto formativo.pdf](Proyecto%20formativo.pdf)
