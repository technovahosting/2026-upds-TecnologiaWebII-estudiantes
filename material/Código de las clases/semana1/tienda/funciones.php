<?php
// Funciones comunes de la Tienda Don Pepe.

date_default_timezone_set('America/La_Paz');

const STOCK_MINIMO = 5;
const FOTO_TAMANO_MAXIMO = 2 * 1024 * 1024;   // 2 MB
const FOTO_TIPOS = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

// Escapa un texto para mostrarlo dentro del HTML.
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 1234.5 -> "Bs 1.234,50"
function bs(float $monto): string
{
    return 'Bs ' . number_format($monto, 2, ',', '.');
}

// "2027-01-20" -> "20/01/2027"; sin fecha -> "—"
function fecha(?string $fecha): string
{
    return $fecha ? date('d/m/Y', strtotime($fecha)) : '—';
}

function valorInventario(array $producto): float
{
    return $producto['precio'] * $producto['stock'];
}

// Devuelve la etiqueta de Bootstrap que indica el estado del stock (con texto y color).
function etiquetaStock(int $stock, int $minimo = STOCK_MINIMO): string
{
    if ($stock === 0) {
        return '<span class="badge text-bg-danger">Sin stock</span>';
    } elseif ($stock <= $minimo) {
        return '<span class="badge text-bg-warning">Stock bajo</span>';
    }
    return '<span class="badge text-bg-success">Disponible</span>';
}

function estaVencido(?string $vence): bool
{
    return $vence !== null && $vence < date('Y-m-d');
}

// Filtra los productos por texto (en el código o el nombre) y por categoría (0 = todas).
function buscarProductos(array $productos, string $texto, int $categoriaId): array
{
    $texto = mb_strtolower(trim($texto));
    return array_filter($productos, function (array $p) use ($texto, $categoriaId): bool {
        $coincideTexto = $texto === ''
            || str_contains(mb_strtolower($p['nombre']), $texto)
            || str_contains(mb_strtolower($p['codigo']), $texto);
        $coincideCategoria = $categoriaId === 0 || $p['categoria_id'] === $categoriaId;
        return $coincideTexto && $coincideCategoria;
    });
}

function buscarPorCodigo(array $productos, string $codigo): ?array
{
    foreach ($productos as $producto) {
        if ($producto['codigo'] === $codigo) {
            return $producto;
        }
    }
    return null;
}

// Revisa los datos del formulario de producto. Devuelve los errores por campo (vacío = todo bien).
function validarProducto(array $datos, array $categorias, array $productos): array
{
    $errores = [];

    if (!preg_match('/^[A-Z0-9-]{3,10}$/', $datos['codigo'])) {
        $errores['codigo'] = 'El código lleva de 3 a 10 letras mayúsculas, números o guiones (ejemplo: P009).';
    } elseif (buscarPorCodigo($productos, $datos['codigo']) !== null) {
        $errores['codigo'] = 'Ya existe un producto con el código ' . $datos['codigo'] . '.';
    }

    $largo = mb_strlen($datos['nombre']);
    if ($largo < 3 || $largo > 60) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 60 caracteres.';
    }

    if (!array_key_exists((int) $datos['categoria_id'], $categorias)) {
        $errores['categoria_id'] = 'Elija una categoría de la lista.';
    }

    if (!is_numeric($datos['precio']) || $datos['precio'] <= 0) {
        $errores['precio'] = 'El precio debe ser un número mayor que cero (use punto para los decimales).';
    }

    if (filter_var($datos['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errores['stock'] = 'El stock debe ser un número entero igual o mayor que cero.';
    }

    if ($datos['vence'] !== '') {
        $fecha = DateTime::createFromFormat('Y-m-d', $datos['vence']);
        if (!$fecha || $fecha->format('Y-m-d') !== $datos['vence']) {
            $errores['vence'] = 'La fecha de vencimiento no es válida.';
        }
    }

    return $errores;
}

// Ruta web de la foto de un producto, o null si todavía no tiene.
function rutaFoto(string $codigo): ?string
{
    foreach (FOTO_TIPOS as $extension) {
        if (is_file(__DIR__ . "/fotos/$codigo.$extension")) {
            return "fotos/$codigo.$extension";
        }
    }
    return null;
}

// Revisa el archivo subido en un campo <input type="file">. Devuelve el mensaje de error o '' si está bien.
function validarFoto(?array $archivo): string
{
    if ($archivo === null || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return 'Elija una imagen.';
    }
    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'La imagen pasa del tamaño permitido (2 MB).';
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return 'La imagen no se pudo recibir (código de error ' . $archivo['error'] . ').';
    }
    if ($archivo['size'] > FOTO_TAMANO_MAXIMO) {
        return 'La imagen pasa del tamaño permitido (2 MB).';
    }
    // No se confía en el nombre ni en el tipo que manda el navegador: se mira el contenido del archivo.
    $info = @getimagesize($archivo['tmp_name']);
    if ($info === false || !isset(FOTO_TIPOS[$info[2]])) {
        return 'El archivo debe ser una imagen JPG, PNG o WEBP.';
    }
    return '';
}

// Guarda la foto como fotos/<código>.<extensión> y borra la anterior si tenía otra extensión.
function guardarFoto(array $archivo, string $codigo): bool
{
    $extension = FOTO_TIPOS[getimagesize($archivo['tmp_name'])[2]];
    foreach (FOTO_TIPOS as $otra) {
        if ($otra !== $extension && is_file(__DIR__ . "/fotos/$codigo.$otra")) {
            unlink(__DIR__ . "/fotos/$codigo.$otra");
        }
    }
    return move_uploaded_file($archivo['tmp_name'], __DIR__ . "/fotos/$codigo.$extension");
}
