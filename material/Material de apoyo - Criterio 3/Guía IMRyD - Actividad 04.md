# Guía IMRyD – Actividad 04

Cómo armar el trabajo de investigación de la [Actividad 04](../../05-actividades.md#4-actividad-04): 4 a 6 páginas,
individual, formato APA 7, estructura **IMRyD** (Introducción, Método, Resultados y Discusión).

Pregunta general de la actividad: *¿cómo usan los servicios web y AJAX los sistemas de las organizaciones de Santa
Cruz para intercambiar y mostrar información?*

## Estructura

| Parte | Qué lleva | Extensión orientativa |
|---|---|---|
| Portada | Título, nombre, asignatura, docente, fecha (formato APA 7 de estudiante). | 1 página (no cuenta) |
| Resumen | 100 a 150 palabras: pregunta, método, hallazgo principal y conclusión. Palabras clave. | 1 párrafo |
| **Introducción** | El tema y por qué importa en Santa Cruz; qué dicen las fuentes sobre REST, SOAP, JSON, XML y AJAX (con citas); la pregunta de investigación y el objetivo. | 1 a 1,5 páginas |
| **Método** | Tipo de estudio (descriptivo, cualitativo); qué fuentes buscó y dónde; qué dos sistemas analizó y cómo (herramientas de desarrollo, pestaña Red); a quién consultó y con qué instrumento; uso de IA si lo hubo. | 0,5 a 1 página |
| **Resultados** | Lo que encontró, sin opinar todavía: tabla de peticiones observadas por sistema y resumen de la consulta. | 1 a 1,5 páginas |
| **Discusión** | Compara los resultados con las fuentes; limitaciones del estudio; propuesta del servicio web que necesita el negocio del equipo; conclusiones. | 1 a 1,5 páginas |
| Referencias | Mínimo cinco fuentes en APA 7, todas citadas en el texto. | — |
| Anexos | Instrumento de la consulta (preguntas) y, si quiere, capturas de la pestaña Red. | — |

## Ejemplo de pregunta de investigación

La pregunta debe poder responderse con lo que usted va a observar y consultar. Ejemplos (elija uno o redacte el
suyo):

- ¿Qué formato de datos (JSON o XML) y qué métodos HTTP usan las páginas de dos organizaciones de Santa Cruz para
  cargar información sin recargarse?
- ¿Qué cuidados de seguridad (HTTPS, tokens, CORS) aplican los servicios web que consumen dos sistemas de
  organizaciones de Santa Cruz?
- ¿Qué servicio web necesitaría una farmacia de barrio para que su página muestre el stock en línea, según lo que
  hacen sistemas similares de la ciudad?

Una pregunta demasiado amplia («¿qué son los servicios web?») no se responde con una investigación: es un tema.

## Cómo registrar lo observado (Resultados)

Abra la página pública del sistema, pulse F12, pestaña **Red** (Network), filtro **Fetch/XHR**, y use la página
normalmente. Anote solo lo público y no copie datos de otras personas.

| Sistema | Acción en la página | Dirección (sin datos personales) | Método | Formato | Código de respuesta |
|---|---|---|---|---|---|
| *Ej.: portal de una universidad* | *Buscar una carrera* | */api/carreras?texto=…* | *GET* | *JSON* | *200* |
| | | | | | |

## Fuentes recomendadas

Fuentes primarias sobre servicios web (las mismas de la carpeta «6. Investigaciones Científicas y Académicas» del
aula):

- Fielding, R. T. (2000). *Architectural styles and the design of network-based software architectures* [Tesis
  doctoral, University of California, Irvine]. Capítulo 5, el estilo REST:
  https://ics.uci.edu/~fielding/pubs/dissertation/rest_arch_style.htm
- W3C. (2007). *SOAP version 1.2* (Recomendación del W3C): https://www.w3.org/TR/soap12/
- IETF. (2017). *RFC 8259: The JavaScript Object Notation (JSON) data interchange format*:
  https://www.rfc-editor.org/rfc/rfc8259
- IETF. (2022). *RFC 9110: HTTP semantics*: https://www.rfc-editor.org/rfc/rfc9110
- IETF. (2015). *RFC 7519: JSON Web Token (JWT)*: https://www.rfc-editor.org/rfc/rfc7519
- OWASP Foundation. (2021). *OWASP Top 10:2021*: https://owasp.org/Top10/es/

Libros de la bibliografía de la asignatura (biblioteca de la universidad y E-libro):

- Patel, S. K. (2014). *Developing responsive web applications with AJAX and jQuery*. Packt Publishing.
- Beati, H. (2016). *PHP: creación de páginas web dinámicas* (2.ª ed.). Alfaomega.

Dónde buscar artículos: [Google Académico](https://scholar.google.com/), [SciELO](https://www.scielo.org/es/) y la
biblioteca digital E-libro (menú superior de la plataforma). Palabras de búsqueda: «servicios web REST», «AJAX
aplicaciones web», «seguridad aplicaciones web», «pequeñas empresas sistemas de información Bolivia».

## Consulta a una persona del medio (anexo)

Entrevista corta (10 a 15 minutos) o cuestionario. Pida permiso, no grabe sin autorización y no publique el nombre
de la persona ni de la organización si no lo autoriza. Preguntas de ejemplo:

1. ¿Su organización publica o consume servicios web? ¿Para qué?
2. ¿Usan REST, SOAP u otro estilo? ¿En qué formato intercambian los datos?
3. ¿Cómo protegen esos servicios (HTTPS, tokens, claves de API, CORS, listas de direcciones permitidas)?
4. ¿Qué problema tuvieron alguna vez con un servicio web y cómo lo resolvieron?
5. ¿Qué recomendaría a quien empieza a programar servicios web?

## Errores frecuentes

- Copiar definiciones sin citarlas: toda idea de otro autor lleva cita (Autor, año).
- Mezclar resultados con opiniones: en Resultados va lo observado; la interpretación va en la Discusión.
- Usar como fuentes blogs sin autor o respuestas de una IA: la IA puede ayudar a redactar o a buscar, pero no es
  una fuente y su uso se declara en el Método.
- Referencias que no aparecen citadas en el texto, o citas sin su referencia.
