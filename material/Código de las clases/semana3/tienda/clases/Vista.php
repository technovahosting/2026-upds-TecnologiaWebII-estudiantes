<?php
declare(strict_types=1);

/**
 * Muestra plantillas de la carpeta vistas/. La plantilla solo presenta datos: no calcula ni valida.
 */
class Vista
{
    /** Página completa: encabezado + plantilla + pie. */
    public static function pagina(string $titulo, string $plantilla, array $datos = []): void
    {
        self::ruta($plantilla);   // si la plantilla no existe, falla antes de imprimir el encabezado
        self::parcial('encabezado', ['titulo' => $titulo]);
        self::parcial($plantilla, $datos);
        self::parcial('pie');
    }

    /** Una sola plantilla. Cada clave de $datos se convierte en una variable dentro de la plantilla. */
    public static function parcial(string $plantilla, array $datos = []): void
    {
        $archivo = self::ruta($plantilla);
        // EXTR_SKIP: las claves plantilla, datos y archivo no pisan las variables de este método (use otros nombres).
        extract($datos, EXTR_SKIP);
        require $archivo;
    }

    private static function ruta(string $plantilla): string
    {
        $archivo = __DIR__ . '/../vistas/' . $plantilla . '.php';
        if (!is_file($archivo)) {
            throw new RuntimeException("No existe la plantilla «{$plantilla}».");
        }
        return $archivo;
    }
}
