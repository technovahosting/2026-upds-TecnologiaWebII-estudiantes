# Práctica - Base de datos de un pequeño negocio

**Clase 14, jueves 21 de enero de 2027** · Tecnología Web II · Equipos de la Actividad 03 (2 a 4 integrantes).

**Criterio 2 (40 %):** crea soluciones webs conectadas a gestores de base de datos mostrando información veraz y
concisa.

## La situación

Un pequeño negocio de Santa Cruz les entrega la base de datos de su sistema y las páginas PHP que dejó el
programador anterior. El dueño quiere tres cosas: reportes en los que pueda confiar, saber si alguien puede entrar
al sistema sin permiso y una propuesta concreta para arreglarlo. Ustedes son el equipo que lo revisa:

1. reconocen la base de datos (tablas, relaciones y diagrama);
2. escriben **consultas preparadas** con PDO;
3. arman **reportes con JOIN** y comprueban si la información es **veraz**;
4. revisan la **seguridad** de una página PHP vulnerable (inyección SQL, XSS, sesiones, roles y contraseñas);
5. proponen y programan las **mejoras**.

Es el ensayo de la [Actividad 03](../../05-actividades.md#3-actividad-03) (base de datos y seguridad del sistema del
equipo) y de la [Valoración 02](../../05-actividades.md#6-valoración-02).

## Material

| Material | Para qué sirve |
|---|---|
| [Documentos por grupo](Documentos%20por%20grupo/) | La hoja de cada grupo (grupo N = caso N): roles, encargo, usuarios de prueba, preguntas con espacio para responder, tabla de hallazgos y guion de la exposición. |
| [Casos de estudio](Casos%20de%20estudio.md) | Los seis casos y sus preguntas, para leer en pantalla. |
| Carpeta [`bd/`](bd/) | Un archivo `.sql` por caso: crea la base de datos completa con sus datos y usuarios. |
| Carpeta [`sitio-heredado/`](sitio-heredado/) | Las páginas PHP del programador anterior (las mismas para los seis casos). **Tienen fallas a propósito: no las usen como modelo.** |

## Los seis casos

| Caso | Negocio | Tema | Base de datos |
|---|---|---|---|
| 1 | Farmacia Nueva Esperanza | Ventas, recetas y lotes con fecha de vencimiento | [`negocio1_farmacia.sql`](bd/negocio1_farmacia.sql) |
| 2 | Ferretería Don Beto | Ventas por unidad, metro, kilo y bolsa; proveedores y reposición | [`negocio2_ferreteria.sql`](bd/negocio2_ferreteria.sql) |
| 3 | Librería y Papelería El Estudiante | Útiles escolares, libros por editorial y campaña escolar | [`negocio3_libreria.sql`](bd/negocio3_libreria.sql) |
| 4 | Panadería La Espiga Dorada | Ventas de mostrador y pedidos de tortas con anticipo | [`negocio4_panaderia.sql`](bd/negocio4_panaderia.sql) |
| 5 | Veterinaria Huellitas | Productos, servicios veterinarios y mascotas de los clientes | [`negocio5_veterinaria.sql`](bd/negocio5_veterinaria.sql) |
| 6 | Celulares Conecta Plus | Venta de equipos con IMEI y garantía, accesorios y repuestos | [`negocio6_celulares.sql`](bd/negocio6_celulares.sql) |

Todos los negocios, personas y datos son ficticios. Las seis bases tienen el mismo núcleo (`negocio`, `categorias`,
`productos`, `clientes`, `usuarios`, `ventas` y `detalle_venta`) y una o dos tablas propias del rubro.

## Qué necesita el equipo

- XAMPP (Apache, PHP 8 y MariaDB) o Laragon, como en la [guía del entorno](../guias/).
- phpMyAdmin o HeidiSQL para ejecutar consultas.
- Papel o draw.io para el diagrama.

## Cómo se trabaja

| Hora | Actividad |
|---|---|
| 19:00 – 19:15 | Presentación, sorteo de casos, carga de la base de datos y de la página heredada. |
| 19:15 – 19:35 | **Parte A.** Reconocimiento: tablas, relaciones y diagrama. |
| 19:35 – 20:05 | **Parte B.** Consultas preparadas con PDO. |
| 20:05 – 20:45 | **Parte C.** Reportes con JOIN: ¿la información es veraz? |
| 20:45 – 21:15 | **Parte D.** Revisión de seguridad de la página heredada. |
| 21:15 – 21:30 | **Parte E.** Propuesta de mejora y armado de la exposición. |
| 21:30 – 22:00 | Exposiciones: 5 minutos por equipo. |

Para las fechas usen como «hoy» el **21 de enero de 2027** (`'2027-01-21'`), así todos los equipos obtienen los
mismos números.

Las pruebas de ataque se hacen **solo en la copia local** de su equipo. Probar inyecciones o robar sesiones en sistemas de terceros sin autorización es un delito; aquí se hace para aprender a defender el sistema.

## Qué se entrega

Un documento del equipo (PDF), con las respuestas numeradas igual que en esta hoja:

1. El diagrama entidad-relación y las respuestas de la Parte A.
2. Cada consulta de las partes B, C y D con su resultado (captura o tabla) y el código PHP de la Parte B.
3. La tabla de hallazgos de seguridad (mínimo seis).
4. El código corregido de `login.php` y `reporte.php` (o el enlace al repositorio del equipo).
5. Los nombres de los integrantes y, si usaron inteligencia artificial, para qué la usaron.

La práctica no tiene puntaje propio: es la preparación de la **Actividad 03** y de la **Valoración 02**. Lo que corrijan aquí es lo mismo que el docente revisará en el sistema de su equipo.

## Exposición (5 minutos)

| Minuto | Contenido |
|---|---|
| 0 – 1 | El negocio, el encargo y el diagrama de la base de datos. |
| 1 – 2 | Un reporte con JOIN ejecutado en vivo y lo que le dice al dueño. |
| 2 – 4 | Los tres problemas de seguridad más graves, demostrados en la copia local, y su corrección. |
| 4 – 5 | ¿La información del sistema es veraz? Qué cambiarían primero. |
