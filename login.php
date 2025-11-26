<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Iniciar Sesión - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Iniciar Sesión</h1>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <p class="mensaje"><?= htmlspecialchars($_SESSION['mensaje']) ?></p>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="login-procesa.php" method="post">
            <p>
                <label>
                    Email
                    <input type="email" name="email" required>
                </label>
            </p>
            <p>
                <label>
                    Contraseña
                    <input type="password" name="password" required>
                </label>
            </p>
            <p>
                <button type="submit">Iniciar Sesión</button>
            </p>
        </form>

        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>