# Material de apoyo – Criterio 1

**Criterio 1 (30 % de la nota):** aplica la POO en la creación de una pequeña aplicación en base al lenguaje de
programación PHP.

Sirve para la [Actividad 01](../../05-actividades.md#1-actividad-01) (10 puntos) y la [Valoración 01](../../05-actividades.md#5-valoración-01) (20 puntos).

## Qué revisar

| Material | Para qué sirve |
|---|---|
| [Presentación Unidad 1 – Desarrollo web del lado del servidor con PHP](../Presentaciones/Unidad%201%20-%20Desarrollo%20web%20del%20lado%20del%20servidor%20con%20PHP.pdf) | Servidor web, PHP, arreglos, funciones, formularios y archivos: la base de la semana 1. |
| [Presentación Unidad 2 – Programación orientada a objetos en PHP](../Presentaciones/Unidad%202%20-%20Programaci%C3%B3n%20orientada%20a%20objetos%20en%20PHP.pdf) | Teoría completa de la POO en PHP: clases, herencia, encapsulamiento, excepciones y plantillas. |
| [Clase 2 – Variables, operadores y control de flujo en PHP](../Clases/Clase%2002%20-%20Variables%2C%20operadores%20y%20control%20de%20flujo%20en%20PHP.docx) | Variables, tipos, operadores y estructuras de control. |
| [Clase 3 – Arreglos y cadenas en PHP](../Clases/Clase%2003%20-%20Arreglos%20y%20cadenas%20en%20PHP.docx) | Arreglos indexados y asociativos, funciones de cadenas. |
| [Clase 4 – Funciones y formularios GET y POST](../Clases/Clase%2004%20-%20Funciones%20y%20formularios%20GET%20y%20POST.docx) | Funciones propias y lectura de formularios con `$_GET` y `$_POST`. |
| [Clase 5 – Recepción de archivos, include y require](../Clases/Clase%2005%20-%20Recepci%C3%B3n%20de%20archivos%2C%20include%20y%20require.docx) | Subir archivos y reutilizar código con `include` y `require`. |
| [Clase 6 – Programación orientada a objetos en PHP](../Clases/Clase%2006%20-%20Programaci%C3%B3n%20orientada%20a%20objetos%20en%20PHP.docx) | Clases, propiedades, métodos, constructores, herencia y encapsulamiento (ejemplo: Tienda Don Pepe). |
| [Clase 7 – Excepciones, manejo de errores y plantillas en PHP](../Clases/Clase%2007%20-%20Excepciones%2C%20manejo%20de%20errores%20y%20plantillas%20en%20PHP.docx) | Excepciones con `try`/`catch`, validación en el constructor y plantillas (templates). |
| [Clase 8 – Práctica integradora de POO en PHP](../Clases/Clase%2008%20-%20Pr%C3%A1ctica%20integradora%20de%20POO%20en%20PHP.docx) | Práctica integradora: una aplicación pequeña completa con POO. |
| [Clase 9 – Valoración 01 - Aplicación pequeña con POO en PHP](../Clases/Clase%2009%20-%20Valoraci%C3%B3n%2001%20-%20Aplicaci%C3%B3n%20peque%C3%B1a%20con%20POO%20en%20PHP.docx) | Instrucciones de la Valoración 01: cómo se trabaja y qué se entrega. |
| [Guía 1 – Preparar el entorno de desarrollo PHP con XAMPP](../guias/Gu%C3%ADa%201%20-%20Preparar%20el%20entorno%20de%20desarrollo%20PHP%20con%20XAMPP.pdf) | Instalar XAMPP, Visual Studio Code y probar el primer `index.php`. |
| [Guía 3 – Programación orientada a objetos en PHP paso a paso](../guias/Gu%C3%ADa%203%20-%20Programaci%C3%B3n%20orientada%20a%20objetos%20en%20PHP%20paso%20a%20paso.pdf) | Ejemplo completo de clases con herencia, excepciones y `spl_autoload_register`. |
| [Guía 2 – Publicar el proyecto PHP en GitHub sin exponer contraseñas](../guias/Gu%C3%ADa%202%20-%20Publicar%20el%20proyecto%20PHP%20en%20GitHub%20sin%20exponer%20contrase%C3%B1as.pdf) | Publicar el repositorio en GitHub con su README (lo piden la Actividad 01 y la Valoración 01). |
| [Curso de PHP 8 desde cero](https://www.youtube.com/playlist?list=PLH_tVOsiVGzneZAQLRNzOlGYVPY1LBwY8) (Carlos Alfaro, video) | Repaso de la sintaxis de PHP, semanas 1 y 2. |
| [POO con PHP desde cero](https://www.youtube.com/playlist?list=PLH_tVOsiVGzm0PGn_HEZbgm_ugEgV7LKV) (Carlos Alfaro, video) | Clases, objetos, herencia e interfaces, paso a paso. |
| [Clases y objetos en el manual de PHP](https://www.php.net/manual/es/language.oop5.php) | Referencia oficial de la POO en PHP. |
| [Excepciones en el manual de PHP](https://www.php.net/manual/es/language.exceptions.php) | Cómo lanzar y capturar excepciones. |
| [Carga automática de clases](https://www.php.net/manual/es/language.oop5.autoload.php) | `spl_autoload_register` para no repetir `require_once`. |

Las grabaciones de la parte práctica de cada clase están en el [canal de Teams de la materia](https://teams.cloud.microsoft/l/channel/19%3AXEeafkwL7Yf-nfqAUE52JWGPTLm9QLkFPIdAdl1xQRc1%40thread.tacv2/General?groupId=e028a0af-c5d3-453f-a584-65b128d57f4a&tenantId=cf263038-f11c-49d2-9183-556a34b747e2) (ingrese con su cuenta institucional).

## Lista de comprobación antes de entregar la Actividad 01

- [ ] Clase `Persona` y, con herencia, `Cliente` y `Empleado`.
- [ ] Clases `Producto` y `Venta` (cliente, empleado, productos, cantidades, fecha y total).
- [ ] Atributos privados o protegidos; los datos inválidos lanzan una excepción con un mensaje claro.
- [ ] Clase `Negocio`: registrar una venta (descuenta el stock), buscar las ventas de un cliente por carnet y total del día.
- [ ] `index.php` con al menos 3 clientes, 2 empleados, 5 productos y 5 ventas, mostrados con una plantilla separada.
- [ ] Al menos un caso de dato inválido capturado con `try`/`catch` y su mensaje en pantalla.
- [ ] Un archivo por clase, cargados con `require_once` o `spl_autoload_register`.
- [ ] Repositorio público con README y su enlace en el texto de la entrega.
- [ ] Informe PDF en APA 7 (`nombre.apellido.pdf`): diagrama de clases, código principal, capturas y enlace; declaración de uso de IA si la hubo.

## Cómo prepararse para la Valoración 01 (jueves 14 de enero)

Es práctica, individual y en el laboratorio. Cada estudiante recibe un caso distinto al inicio de la clase, así que
los casos no se publican aquí. Para llegar preparado:

1. Practique armar desde cero, sin base de datos, dos o tres clases con herencia, un formulario y un listado que guarde
   los objetos en la sesión (`$_SESSION`).
2. Programe el cálculo que pida el caso (un total, un descuento, un promedio) como método de una clase, no en la página.
3. Valide con excepciones y muestre el mensaje sin perder lo que el usuario escribió en el formulario.
4. Tenga listo su entorno (XAMPP, editor y Git) y sepa crear y subir un repositorio en pocos minutos (Guía 2).
5. Ensaye la defensa oral: explicar por qué una clase hereda de otra y hacer un cambio en vivo.
