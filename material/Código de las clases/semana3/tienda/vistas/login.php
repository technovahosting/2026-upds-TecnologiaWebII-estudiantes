<?php
/** @var string $usuario lo que escribió (nunca se devuelve la contraseña) */
/** @var ?string $error */
/** @var bool $salio */
?>
<div class="row">
    <div class="col-sm-8 col-md-5 col-lg-4">
        <?php if ($salio): ?>
            <div class="alert alert-info" role="alert">Cerró su sesión.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <?= Csrf::campo() ?>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input id="usuario" name="usuario" class="form-control" value="<?= e($usuario) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input id="clave" name="clave" type="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Ingresar</button>
        </form>
    </div>
</div>
