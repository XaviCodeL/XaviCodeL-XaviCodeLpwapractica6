<?php
session_start();
require_once('../../config/conexion.php');

// 1. Verificamos que venga un ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Ejecutamos el borrado
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

// 3. Regresamos al listado de usuarios
header("Location: usuarios.php");
exit();
?>