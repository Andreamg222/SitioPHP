<?php
require_once "Bd.php";

session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception('Debes iniciar sesión para realizar esta acción.');
    }

    $id = $_POST['id'] ?? 0;
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || empty($email)) {
        throw new Exception('Nombre y email son obligatorios.');
    }

    if (!empty($password) && $password !== $password2) {
        throw new Exception('Las contraseñas no coinciden.');
    }

    if (!empty($password) && strlen($password) < 6) {
        throw new Exception('La contraseña debe tener al menos 6 caracteres.');
    }

    $pdo = Bd::pdo();

    // Verificar si el email ya existe en otro usuario
    $stmt = $pdo->prepare("SELECT USU_ID FROM USUARIO WHERE USU_EMAIL = ? AND USU_ID != ?");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        throw new Exception('El email ya está registrado por otro usuario.');
    }

    // Actualizar usuario
    if (!empty($password)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_EMAIL = ?, USU_PASSWORD = ?, USU_NOMBRE = ? WHERE USU_ID = ?");
        $stmt->execute([$email, $passwordHash, $nombre, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_EMAIL = ?, USU_NOMBRE = ? WHERE USU_ID = ?");
        $stmt->execute([$email, $nombre, $id]);
    }

    $_SESSION['mensaje'] = "Usuario actualizado exitosamente.";
    header('Location: usuarios.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: usuario-editar.php?id=' . ($_POST['id'] ?? ''));
    exit;
}