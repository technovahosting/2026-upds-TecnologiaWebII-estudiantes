# Práctica - Base de datos de un pequeño negocio – Casos de estudio

Seis negocios ficticios de Santa Cruz para la práctica de la clase 14 ([instrucciones](README.md)). Cada equipo trabaja **un** caso. Las partes A, B, D y E son iguales para todos; cambian los datos, los valores de prueba de la Parte B y los tres últimos reportes de la Parte C.

## Parte A. Reconocimiento (todos los casos)

1. Hagan el inventario de tablas: para qué sirve cada una, cuántas filas tiene y cuál es su clave primaria.
2. Dibujen el diagrama entidad-relación con todas las tablas y sus claves foráneas.
3. ¿Qué tablas o columnas son propias del rubro de este negocio? ¿Qué guarda cada una?
4. Describan el recorrido de una venta por las tablas: qué filas se escriben y en qué orden.

## Parte D. Revisión de seguridad (todos los casos)

La carpeta `sitio-heredado` tiene las páginas que dejó el programador anterior: `conexion.php`, `login.php`, `inicio.php`, `reporte.php` y `salir.php`. Léanlas con calma antes de probar nada.

- En `login.php`, ¿cómo se arma la consulta del usuario? Escriban como usuario `' OR '1'='1` y una clave cualquiera. ¿Qué pasa? ¿Por qué no entran? ¿Eso quiere decir que la página es segura?
- Lean la línea que compara la clave. ¿Qué permite el segundo término de la comparación? ¿Qué podría hacer alguien que, además, logra manipular la consulta con `UNION SELECT`? Expliquen la idea (no hace falta lograrlo).
- ¿La página de ingreso deja entrar a un usuario desactivado? Busquen en el código la condición que falta.
- Abran `reporte.php` en una ventana privada del navegador, sin haber iniciado sesión. ¿Qué pasa? ¿Y si ingresan como el usuario de inventario y escriben la dirección a mano?
- En la dirección del reporte, cambien el número del vendedor por `0 OR 1=1`. ¿Qué muestra? ¿Qué otra parte de la dirección también llega pegada al SQL?
- Pidan el reporte del 12 al 20 de enero de 2027 y busquen la venta del cliente de CI 0000000. ¿Qué ven en pantalla? ¿Qué hay realmente guardado en la base de datos y por qué el navegador lo ejecuta?
- Comparen el total del reporte de enero con su consulta C5. ¿El reporte es veraz?
- Revisen `conexion.php` y `salir.php`. ¿Qué problemas tienen?

## Parte E. Propuesta de mejora (todos los casos)

- Reescriban `login.php`: consulta preparada, solo `password_verify`, solo usuarios activos, `session_regenerate_id(true)` al entrar y `htmlspecialchars` en todo lo que se muestra.
- Reescriban `reporte.php`: exigir sesión y rol de administrador, validar las fechas y el vendedor, consulta preparada, excluir las ventas anuladas y escapar los datos al mostrarlos.
- ¿Qué hacen con los usuarios `caja` y `prueba` y con el ex vendedor? Escriban las sentencias SQL y expliquen cómo obligarían a cambiar las claves (las claves nuevas se generan con `password_hash` en PHP, no en SQL).
- Propongan dos restricciones para la base (por ejemplo, `CHECK (stock >= 0)`) y qué deben hacer antes con los datos actuales para poder aplicarlas.
- ¿Qué de todo esto aplicarán en el sistema de su equipo para la Actividad 03?

---

## Caso 1. Farmacia Nueva Esperanza

*Ventas, recetas y lotes con fecha de vencimiento*

**Base de datos:** [`bd/negocio1_farmacia.sql`](bd/negocio1_farmacia.sql) · **Documento del grupo:** [Grupo 1](Documentos%20por%20grupo/)

La farmacia Nueva Esperanza vende con un sistema que hizo un sobrino del dueño hace tres años. El dueño quiere controlar mejor los medicamentos vencidos y sospecha que el reporte de ventas «no le cuadra» con la caja. Además, una cajera le contó que alguien entró al sistema con un usuario que ya no existe. Les entrega una copia de la base de datos y de las páginas PHP para que le digan qué pasa y cómo arreglarlo.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «500 mg». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 5198363: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Primeros auxilios». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Lotes vencidos al 21 de enero de 2027 que todavía tienen unidades, con su valor a precio de venta. ¿Cuántos son y cuánto dinero representan?
- **C7.** Unidades vendidas en enero de 2027 de productos que requieren receta, por producto (sin anuladas).
- **C8.** Productos cuyo stock no coincide con la suma de las cantidades de sus lotes.

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.

---

## Caso 2. Ferretería Don Beto

*Ventas por unidad, metro, kilo y bolsa; proveedores y reposición*

**Base de datos:** [`bd/negocio2_ferreteria.sql`](bd/negocio2_ferreteria.sql) · **Documento del grupo:** [Grupo 2](Documentos%20por%20grupo/)

Don Beto atiende su ferretería con su familia. Cada lunes llama a sus proveedores para reponer lo que falta, pero la lista la arma de memoria y siempre se le acaba algo. Quiere que el sistema le diga qué pedir y a quién, y que el reporte de ventas sea confiable. Un vendedor que despidió en noviembre comentó que «el sistema es fácil de abrir». Les entrega la base de datos y las páginas PHP.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «PVC». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 8715094: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Construcción». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Lista de pedido del lunes: productos en su stock mínimo o por debajo, con el proveedor y su teléfono (incluya los que no tienen proveedor).
- **C7.** Productos que no tienen proveedor asignado. ¿Por qué un JOIN común (INNER) los haría desaparecer del reporte anterior?
- **C8.** Bolsas de cemento vendidas por mes (sin anuladas).

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.

---

## Caso 3. Librería y Papelería El Estudiante

*Útiles escolares, libros por editorial y campaña escolar*

**Base de datos:** [`bd/negocio3_libreria.sql`](bd/negocio3_libreria.sql) · **Documento del grupo:** [Grupo 3](Documentos%20por%20grupo/)

La librería El Estudiante se prepara para la campaña escolar de febrero, cuando vende en un mes lo que en el resto del año. La dueña quiere saber qué se vende más, qué tiene parado en el depósito y qué editoriales le conviene pedir. También quiere que el sistema sea seguro antes de contratar dos vendedores temporales. Les entrega la base de datos y las páginas PHP.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «cuaderno». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 4621859: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Literatura». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Importe vendido por tipo de producto (libro o útil) en cada mes, sin anuladas. ¿Se nota el inicio de la campaña escolar?
- **C7.** Libros por editorial (cantidad de títulos y unidades en stock), incluidas las editoriales que no tienen ningún libro.
- **C8.** Productos activos que nunca se vendieron (mercadería parada).

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.

---

## Caso 4. Panadería La Espiga Dorada

*Ventas de mostrador y pedidos de tortas con anticipo*

**Base de datos:** [`bd/negocio4_panaderia.sql`](bd/negocio4_panaderia.sql) · **Documento del grupo:** [Grupo 4](Documentos%20por%20grupo/)

La Espiga Dorada vende pan y masas en el mostrador y toma pedidos de tortas para cumpleaños con un anticipo. El mes pasado una clienta llegó por su torta y nadie la había preparado, y la dueña no sabe cuánto dinero de anticipos tiene comprometido. Tampoco sabe a qué hora conviene tener más pan listo. Les entrega la base de datos y las páginas PHP del sistema.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «torta». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 3866004: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Masas dulces». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Pedidos atrasados: siguen pendientes y su fecha de entrega ya pasó (al 21 de enero de 2027), con el nombre y el teléfono del cliente.
- **C7.** Pedidos pendientes: cuántos son, cuánto suman, cuánto se cobró de anticipo y cuánto falta cobrar. ¿Hay algún dato imposible?
- **C8.** Ventas de mostrador por hora del día (número de ventas e importe, sin anuladas). ¿A qué horas conviene tener más pan listo?

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.

---

## Caso 5. Veterinaria Huellitas

*Productos, servicios veterinarios y mascotas de los clientes*

**Base de datos:** [`bd/negocio5_veterinaria.sql`](bd/negocio5_veterinaria.sql) · **Documento del grupo:** [Grupo 5](Documentos%20por%20grupo/)

La veterinaria Huellitas vende alimentos y accesorios y además atiende consultas, vacunas y baños. En el mismo sistema registra productos y servicios, y el reporte de «productos por acabarse» siempre sale lleno de servicios. La veterinaria quiere saber cuánto ganan con los servicios frente a la tienda y quiere proteger los datos de sus clientes. Les entrega la base de datos y las páginas PHP.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «perro». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 6127627: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Higiene». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Importe de servicios frente a productos en todo el período (sin anuladas).
- **C7.** Atenciones (ventas con una mascota registrada) por especie, sin anuladas.
- **C8.** Productos (no servicios) en su stock mínimo o por debajo. Compárelo con la misma consulta sin el filtro de servicios: ¿cuántas filas «sobran»?

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.

---

## Caso 6. Celulares Conecta Plus

*Venta de equipos con IMEI y garantía, accesorios y repuestos*

**Base de datos:** [`bd/negocio6_celulares.sql`](bd/negocio6_celulares.sql) · **Documento del grupo:** [Grupo 6](Documentos%20por%20grupo/)

Conecta Plus vende celulares, tablets y accesorios en una galería del centro. Cada equipo sale con una garantía de 6 o 12 meses registrada con su IMEI. Hubo reclamos de clientes a quienes se les negó una garantía vigente y de otros que la cobraron por un equipo que habían devuelto. El dueño quiere ordenar las garantías y asegurar el sistema. Les entrega la base de datos y las páginas PHP.

### Parte B. Consultas preparadas

- **B1.** Búsqueda de productos: los productos activos cuyo código sea igual al texto buscado o cuyo nombre lo contenga. Pruébela buscando «cargador». ¿Cuántos productos encuentra?
- **B2.** Compras de un cliente a partir de su CI o NIT. Pruébela con el cliente de CI 8063315: ¿cuántas compras tiene, cuántas están anuladas y cuánto suman las que no lo están?
- **B3.** Productos de una categoría que están en su stock mínimo o por debajo. Pruébela con la categoría «Accesorios». ¿Cuáles hay que reponer?

### Parte C. Reportes con JOIN

- **C1.** Los cinco productos más vendidos del 1 al 20 de enero de 2027 (unidades e importe), sin contar las ventas anuladas.
- **C2.** Importe vendido por categoría en todo el período (octubre de 2026 a enero de 2027), sin anuladas, de mayor a menor. ¿Qué categoría deja más dinero?
- **C3.** Los cinco clientes que más compraron en el período (número de compras y monto), sin anuladas.
- **C4.** ¿La información es veraz? Busquen las ventas cuyo total guardado no coincide con la suma de su detalle. ¿Cuántas son y cuál es la diferencia en cada una?
- **C5.** Ventas por mes con y sin las ventas anuladas. ¿Cuánto dinero «de más» mostraría un reporte que se olvida de la columna anulada?
- **C6.** Garantías vigentes al 21 de enero de 2027 (vencen ese día o después).
- **C7.** Garantías que pertenecen a ventas anuladas (equipos devueltos que todavía tienen garantía).
- **C8.** Importe vendido por marca en el período (sin anuladas), de mayor a menor.

### Consultas de seguridad (Parte D)

- **D1.** Usuarios cuya clave NO está guardada con password_hash (un hash de PHP empieza con $2y$).
- **D2.** Usuarios con rol administrador y activos. ¿Todos deberían existir?
- **D3.** Usuarios desactivados que tienen ventas registradas, con la fecha de su última venta.
- **D4.** Clientes cuyo nombre contiene caracteres de HTML (< o >).
- **D5.** Productos con stock negativo o precio menor o igual a cero.
