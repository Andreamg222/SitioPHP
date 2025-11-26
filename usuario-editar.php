<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Editar Usuario - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Editar Usuario</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <?php
            require_once "Bd.php";
            $id = $_GET['id'] ?? 0;
            
            $pdo = Bd::pdo();
            $stmt = $pdo->prepare("SELECT USU_ID, USU_EMAIL, USU_NOMBRE FROM USUARIO WHERE USU_ID = ?");
            $stmt->execute([$id]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$usuario) {
                $_SESSION['error'] = "Usuario no encontrado.";
                header('Location: usuarios.php');
                exit;
            }
            ?>

            <form action="usuario-actualizar.php" method="post">
                <input type="hidden" name="id" value="<?= $usuario['USU_ID'] ?>">
                
                <p>
                    <label>
                        Nombre *
                        <input type="text" name="nombre" required value="<?= htmlspecialchars($usuario['USU_NOMBRE']) ?>">
                    </label>
                </p>
                <p>
                    <label>
                        Email *
                        <input type="email" name="email" required value="<?= htmlspecialchars($usuario['USU_EMAIL']) ?>">
                    </label>
                </p>
                <p>
                    <label>
                        Nueva Contraseña (dejar en blanco para no cambiar)
                        <input type="password" name="password">
                    </label>
                </p>
                <p>
                    <label>
                        Repetir Nueva Contraseña
                        <input type="password" name="password2">
                    </label>
                </p>
                <p>* Campos obligatorios</p>
                <p>
                    <button type="submit">Actualizar Usuario</button>
                    <a href="usuarios.php" style="margin-left: 10px; color: #333;">Cancelar</a>
                </p>
            </form>
        <?php else: ?>
            <p>Debes <a href="login.php">iniciar sesión</a> para editar usuarios.</p>
        <?php endif; ?>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>