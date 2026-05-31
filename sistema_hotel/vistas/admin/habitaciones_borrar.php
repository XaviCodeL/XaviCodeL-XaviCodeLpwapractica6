<?php
session_start();
require_once('../../config/conexion.php');

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: habitaciones.php");
exit();
?>