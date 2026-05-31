<?php
session_start();

if (isset($_SESSION['user_id'])) {
    // Si ya inició sesión, lo mandamos al panel que le corresponde
    header("Location: vistas/admin/index.php"); 
    exit();
} else {
    // Si no ha iniciado, lo mandamos al login
    header("Location: login.php");
    exit();
}
?>