# Proyecto Formativo

Material para armar y defender el proyecto formativo de Tecnología Web II: **«Implementar una aplicación web segura
con base de datos para gestionar productos y ventas en pequeños negocios de Santa Cruz»**. Se entrega con el
[Entregable final](../../05-actividades.md#7-entregable-final) el lunes 1 de febrero de 2027.

## Qué revisar

| Material | Para qué sirve |
|---|---|
| [Proyecto formativo](../../04-proyecto-formativo.md) ([documento base en PDF](../../Proyecto%20formativo.pdf)) | Título, problema del contexto, objetivos, instrucciones, cronograma y evaluación: es el documento base. |
| [Ejemplo de informe – Proyecto formativo](Ejemplo%20de%20informe%20-%20Proyecto%20formativo%20Tecnolog%C3%ADa%20Web%20II.pdf) | Un informe completo de ejemplo (otro negocio): estructura, tablas, capturas y referencias. Úselo como guía, no para copiar. |
| [Material de apoyo – Criterio 1](../Material%20de%20apoyo%20-%20Criterio%201/README.md) | Las clases del sistema (POO en PHP). |
| [Material de apoyo – Criterio 2](../Material%20de%20apoyo%20-%20Criterio%202/README.md) | Base de datos, seguridad y la [lista de comprobación de seguridad](../Material%20de%20apoyo%20-%20Criterio%202/Lista%20de%20comprobaci%C3%B3n%20de%20seguridad%20-%20Actividad%2003.md). |
| [Material de apoyo – Criterio 3](../Material%20de%20apoyo%20-%20Criterio%203/README.md) | El servicio REST, AJAX, CORS y JWT. |
| [Guía 2 – Publicar el proyecto PHP en GitHub sin exponer contraseñas](../guias/Gu%C3%ADa%202%20-%20Publicar%20el%20proyecto%20PHP%20en%20GitHub%20sin%20exponer%20contrase%C3%B1as.pdf) | El repositorio que se entrega, sin contraseñas. |

## Cómo armar el informe

Formato APA 7, en PDF, que cada integrante sube nombrado `nombre.apellido.pdf`. Siga este orden (el mismo del ejemplo
de informe):

1. **Portada:** título del proyecto, negocio elegido, integrantes, asignatura, docente y fecha.
2. **Introducción:** el negocio y por qué necesita el sistema.
3. **Problema del contexto:** cómo trabaja hoy el negocio (cuaderno, planilla) y qué consecuencias tiene, en sus
   palabras y con datos del relevamiento.
4. **Objetivos:** general y específicos (uno por criterio: POO, base de datos con seguridad, servicios web con AJAX).
5. **Diseño:** diagrama de clases, diagrama entidad-relación, roles y permisos (tabla rol / página o servicio), lista
   de servicios del API.
6. **Desarrollo:** cómo se construyó, con el código más importante explicado (no todo el código): clases, conexión
   PDO, inicio de sesión, control de roles, reporte, servicio REST y llamadas fetch.
7. **Pruebas del servicio web:** tabla con cada petición (método, dirección, token, cuerpo), el código esperado y el
   obtenido; pruebas de seguridad (inyección, rol equivocado, token vencido o manipulado, origen no permitido).
8. **Conclusiones:** qué se logró, qué falta y qué aprendió el equipo.
9. **Referencias** en APA 7 y **anexos:** capturas, lista de comprobación de seguridad, declaración de uso de IA
   (herramienta, para qué y qué se corrigió) y enlace al repositorio.

## Lista de comprobación del entregable

- [ ] Sistema PHP con base de datos, inicio de sesión y tres roles funcionando (de la Actividad 03).
- [ ] Servicio REST en ASP.NET Core con JWT y CORS, consumido con AJAX desde las páginas PHP.
- [ ] CRUD de productos sin recargar la página, validación en el momento y autocompletado.
- [ ] Repositorio público con README, script SQL, usuarios de prueba y commits de todos.
- [ ] Informe en PDF con la estructura de arriba.
- [ ] Demostración ensayada y repartida, pero todos conocen todo.

## Para la defensa (lunes 1 de febrero)

1. Lleve el sistema funcionando en su computadora: base cargada, sitio PHP en XAMPP y servicio con `dotnet run`.
   No dependa de la red del aula.
2. Tenga datos de ejemplo cargados para no perder tiempo llenando formularios.
3. Tenga abiertos el repositorio, la herramienta de desarrollo del navegador (pestaña Red) y el informe.
4. Prepare una demostración de seguridad: un rol sin permiso que es rechazado y un token manipulado que la API rechaza.
5. El docente puede pedir a cualquier integrante que explique o modifique cualquier parte.

## Autoevaluación y coevaluación (después de la defensa)

Al terminar el proyecto, cada integrante llena el
[formulario de autoevaluación y coevaluación](Formulario%20-%20Autoevaluaci%C3%B3n%20y%20coevaluaci%C3%B3n%20del%20proyecto%20formativo.pdf)
y lo sube en PDF a la tarea del aula virtual (lunes 1 de febrero, hasta las 23:59). No tiene puntaje propio: sirve
para reflexionar sobre lo aprendido y el trabajo en equipo, y el docente la usa como información para la defensa
individual. Lo que escriba es confidencial.
