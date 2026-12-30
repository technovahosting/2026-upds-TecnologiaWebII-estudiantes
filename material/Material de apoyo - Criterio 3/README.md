# Material de apoyo – Criterio 3

**Criterio 3 (30 % de la nota):** implementa servicios web en concordancia a la tecnología AJAX para descargar
información.

Sirve para la [Actividad 04](../../05-actividades.md#4-actividad-04) (15 puntos, investigación IMRyD) y el
[Entregable final](../../05-actividades.md#7-entregable-final) (15 puntos, grupal).

## Qué revisar

| Material | Para qué sirve |
|---|---|
| [Presentación Unidad 4 – Servicios web en ASP.NET Core y AJAX](../Presentaciones/Unidad%204%20-%20Servicios%20web%20en%20ASP.NET%20Core%20y%20AJAX.pdf) | Teoría completa: REST, JSON, códigos HTTP, CORS, token JWT y consumo con fetch desde PHP. |
| [Clase 16 – Servicios web, JSON y XML; primer servicio con ASP.NET Core Web API](../Clases/Clase%2016%20-%20Servicios%20web%2C%20JSON%20y%20XML%3B%20primer%20servicio%20con%20ASP.NET%20Core%20Web%20API.docx) | Qué es un servicio web: JSON y XML, SOAP y REST; primer proyecto ASP.NET Core Web API. |
| [Clase 17 – Servicio REST conectado a MySQL, códigos HTTP y OpenAPI](../Clases/Clase%2017%20-%20Servicio%20REST%20conectado%20a%20MySQL%2C%20c%C3%B3digos%20HTTP%20y%20OpenAPI.docx) | El servicio REST conectado a MySQL con MySqlConnector, códigos HTTP y OpenAPI. |
| [Clase 18 – Consumir el servicio .NET desde PHP con AJAX (fetch y CORS)](../Clases/Clase%2018%20-%20Consumir%20el%20servicio%20.NET%20desde%20PHP%20con%20AJAX%20%28fetch%20y%20CORS%29.docx) | Consumir el servicio desde las páginas PHP con fetch y CORS: validación, autocompletar y tabla. |
| [Clase 19 – Seguridad del servicio con JWT y roles; CRUD con AJAX y avance del entregable](../Clases/Clase%2019%20-%20Seguridad%20del%20servicio%20con%20JWT%20y%20roles%3B%20CRUD%20con%20AJAX%20y%20avance%20del%20entregable.docx) | Proteger el servicio con un token JWT y roles; CRUD con AJAX. |
| [Guía 6 – Primer servicio web REST con ASP.NET Core y MySqlConnector](../guias/Gu%C3%ADa%206%20-%20Primer%20servicio%20web%20REST%20con%20ASP.NET%20Core%20y%20MySqlConnector.pdf) | El primer servicio REST en ASP.NET Core, conectado a la base de la tienda. |
| [Guía 7 – Consumir el servicio con AJAX desde PHP, con CORS y token JWT](../guias/Gu%C3%ADa%207%20-%20Consumir%20el%20servicio%20con%20AJAX%20desde%20PHP%2C%20con%20CORS%20y%20token%20JWT.pdf) | Llamar al servicio desde PHP con fetch, configurar CORS y enviar el token JWT. |
| [Laboratorio de Login Seguro (simulador), sección 6](../simulador/index.html) | Ver en el navegador una petición fetch con token: 200, 401 por token manipulado o vencido, 403 por rol y bloqueo de CORS. |
| [**Guía IMRyD – Actividad 04**](Gu%C3%ADa%20IMRyD%20-%20Actividad%2004.md) | Estructura del trabajo de investigación, ejemplo de pregunta, método y fuentes. |
| [Creación de una API web con ASP.NET Core](https://www.youtube.com/watch?v=IhzQUI6XHPw) (Informática DP, video) | Una API paso a paso. |
| [Web APIs con .NET: crear y consumir una API](https://www.youtube.com/watch?v=OuiExAqVapk) (Carlos Piedra Bonilla, video) | Crear y consumir un servicio. |
| [Fetch con async-await](https://www.youtube.com/watch?v=GP8OCiJLeN4) y [formulario con Fetch, PHP y CORS](https://www.youtube.com/watch?v=Fu8U4ICAO_Y) (jonmircha, videos) | AJAX con fetch y el problema de CORS. |
| [Tutorial: API mínima con ASP.NET Core](https://learn.microsoft.com/es-es/aspnet/core/tutorials/min-web-api) | Documentación oficial de Microsoft. |
| [CORS en ASP.NET Core](https://learn.microsoft.com/es-es/aspnet/core/security/cors) | Permitir que solo el sitio PHP llame al servicio. |
| [Uso de fetch (MDN)](https://developer.mozilla.org/es/docs/Web/API/Fetch_API/Using_Fetch) y [códigos HTTP (MDN)](https://developer.mozilla.org/es/docs/Web/HTTP/Status) | Referencia de fetch y de los códigos de respuesta. |

Los videos usan versiones anteriores de .NET en algunos casos: los conceptos son los mismos; ante una diferencia,
siga lo visto en clase. Las grabaciones de la parte práctica de cada clase están en el [canal de Teams de la materia](https://teams.cloud.microsoft/l/channel/19%3AXEeafkwL7Yf-nfqAUE52JWGPTLm9QLkFPIdAdl1xQRc1%40thread.tacv2/General?groupId=e028a0af-c5d3-453f-a584-65b128d57f4a&tenantId=cf263038-f11c-49d2-9183-556a34b747e2) (ingrese con su cuenta institucional).

## Lista de comprobación antes de entregar la Actividad 04

- [ ] Pregunta de investigación clara en la introducción (vea la [guía IMRyD](Gu%C3%ADa%20IMRyD%20-%20Actividad%2004.md)).
- [ ] Al menos cinco fuentes confiables, citadas en el texto y en las referencias en APA 7.
- [ ] Dos sistemas web locales analizados con la pestaña Red del navegador, sin entrar a zonas privadas.
- [ ] Consulta a una persona que trabaje en desarrollo, con el instrumento en un anexo.
- [ ] Resultados en tablas o figuras; discusión que compara fuentes y práctica; propuesta para el negocio del equipo.
- [ ] Estructura IMRyD, 4 a 6 páginas, `nombre.apellido.pdf`, declaración de IA en el método si la usó.

## Lista de comprobación antes del Entregable final (lunes 1 de febrero)

- [ ] Servicio REST en ASP.NET Core: listar, consultar uno, registrar, modificar y eliminar productos en JSON.
- [ ] Códigos HTTP adecuados (200, 201, 204, 400, 401, 403, 404).
- [ ] Token JWT obtenido al iniciar sesión; el rol viaja en el token y la API lo respeta.
- [ ] CORS que acepta solo el origen del sitio PHP.
- [ ] CRUD de productos con AJAX, sin recargar la página.
- [ ] Validación en el momento (código o carnet repetido) y autocompletado del producto al registrar una venta.
- [ ] README con instalación, usuarios de prueba, `dotnet run` y ejemplos de petición y respuesta de cada servicio.
- [ ] Informe del proyecto formativo (vea [Proyecto Formativo](../Proyecto%20Formativo/README.md)).
- [ ] Demostración ensayada: cada integrante puede explicar y modificar cualquier parte.
