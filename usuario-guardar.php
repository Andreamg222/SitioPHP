<?php
require_once "Bd.php";

session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception('Debes iniciar sesión para realizar esta acción.');
    }

    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        throw new Exception('Todos los campos son obligatorios.');
    }

    if ($password !== $password2) {
        throw new Exception('Las contraseñas no coinciden.');
    }

    if (strlen($password) < 6) {
        throw new Exception('La contraseña debe tener al menos 6 caracteres.');
    }

    // Verificar si el email ya existe
    $pdo = Bd::pdo();
    $stmt = $pdo->prepare("SELECT USU_ID FROM USUARIO WHERE USU_EMAIL = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        throw new Exception('El email ya está registrado.');
    }

    // Hash de la contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $pdo->prepare("INSERT INTO USUARIO (USU_EMAIL, USU_PASSWORD, USU_NOMBRE) VALUES (?, ?, ?)");
    $stmt->execute([$email, $passwordHash, $nombre]);

    $_SESSION['mensaje'] = "Usuario creado exitosamente.";
    header('Location: usuarios.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: usuario-nuevo.php');
    exit;
}