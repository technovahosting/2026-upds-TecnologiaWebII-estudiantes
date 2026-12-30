<?php
declare(strict_types=1);

/**
 * Consultas de solo lectura que unen varias tablas para los reportes.
 * Devuelven filas (arreglos): un reporte muestra datos resumidos, no objetos del negocio.
 */
class ReporteRepositorio
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::obtener();
    }

    /** Un renglón por categoría, aunque no tenga productos (LEFT JOIN). */
    public function stockPorCategoria(): array
    {
        $sentencia = $this->pdo->prepare(
            'SELECT c.nombre AS categoria,
                    COUNT(p.id) AS productos,
                    COALESCE(SUM(p.stock), 0) AS unidades,
                    SUM(CASE WHEN p.stock < :minimo THEN 1 ELSE 0 END) AS stock_bajo
             FROM categorias c
             LEFT JOIN productos p ON p.categoria_id = c.id
             GROUP BY c.id, c.nombre
             ORDER BY c.nombre'
        );
        $sentencia->execute(['minimo' => Producto::STOCK_MINIMO]);
        return $sentencia->fetchAll();
    }

    /** Movimientos entre dos fechas (las dos incluidas). $tipo: 'entrada', 'salida' o '' para ambos. */
    public function movimientos(string $desde, string $hasta, string $tipo = ''): array
    {
        $sql = 'SELECT m.fecha, m.tipo, m.cantidad, p.codigo, p.nombre AS producto, u.nombre AS usuario
                FROM movimientos m
                INNER JOIN productos p ON p.id = m.producto_id
                INNER JOIN usuarios u ON u.id = m.usuario_id
                WHERE m.fecha >= :desde AND m.fecha < DATE_ADD(:hasta, INTERVAL 1 DAY)';
        $parametros = ['desde' => $desde, 'hasta' => $hasta];

        // El filtro opcional se agrega como texto fijo; el valor va siempre como parámetro
        if ($tipo !== '') {
            $sql .= ' AND m.tipo = :tipo';
            $parametros['tipo'] = $tipo;
        }
        $sql .= ' ORDER BY m.fecha';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->fetchAll();
    }
}
