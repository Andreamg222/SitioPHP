<?php
require_once "Bd.php";

session_start();

try {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        throw new Exception('Email y contraseña son requeridos.');
    }

    $pdo = Bd::pdo();
    $stmt = $pdo->prepare("SELECT USU_ID, USU_EMAIL, USU_PASSWORD, USU_NOMBRE FROM USUARIO WHERE USU_EMAIL = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($password, $usuario['USU_PASSWORD'])) {
        throw new Exception('Credenciales incorrectas.');
    }

    // Iniciar sesión
    $_SESSION['usuario_id'] = $usuario['USU_ID'];
    $_SESSION['usuario_email'] = $usuario['USU_EMAIL'];
    $_SESSION['usuario_nombre'] = $usuario['USU_NOMBRE'];

    header('Location: index.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: login.php');
    exit;
}