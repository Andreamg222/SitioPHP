<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Nuevo Usuario - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Nuevo Usuario</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <form action="usuario-guardar.php" method="post">
                <p>
                    <label>
                        Nombre *
                        <input type="text" name="nombre" required value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                    </label>
                </p>
                <p>
                    <label>
                        Email *
                        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </label>
                </p>
                <p>
                    <label>
                        Contraseña *
                        <input type="password" name="password" required>
                    </label>
                </p>
                <p>
                    <label>
                        Repetir Contraseña *
                        <input type="password" name="password2" required>
                    </label>
                </p>
                <p>* Campos obligatorios</p>
                <p>
                    <button type="submit">Guardar Usuario</button>
                    <a href="usuarios.php" style="margin-left: 10px; color: #333;">Cancelar</a>
                </p>
            </form>
        <?php else: ?>
            <p>Debes <a href="login.php">iniciar sesión</a> para crear usuarios.</p>
        <?php endif; ?>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>