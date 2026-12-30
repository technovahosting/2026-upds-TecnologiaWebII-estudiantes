<?php
// Formulario de inicio de sesión.
require __DIR__ . '/inicio.php';

if (Auth::usuario()) {
    redirigir('panel.php');
}

$usuario = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';
    if (Auth::intentar(Conexion::obtener(), $usuario, $clave)) {
        redirigir('panel.php');
    }
    $error = 'Usuario o contraseña incorrectos.'; // el mismo mensaje en los dos casos
}

$titulo = 'Ingresar';
require __DIR__ . '/vistas/encabezado.php';
?>
<form method="post" class="card card-body mx-auto" style="max-width: 22rem">
  <h1 class="h4 mb-3">Ingresar al sistema</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <label class="form-label" for="usuario">Usuario</label>
  <input class="form-control mb-3" id="usuario" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" required>
  <label class="form-label" for="clave">Contraseña</label>
  <input class="form-control mb-3" id="clave" name="clave" type="password" autocomplete="current-password" required>
  <button class="btn btn-primary w-100">Ingresar</button>
</form>
<?php require __DIR__ . '/vistas/pie.php'; ?>
