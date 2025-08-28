<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
require_once './models/Publicacion.php';
$publicacionModel = new Publicacion();
$publicaciones = $publicacionModel->obtenerTodas();
?>

<script src="public/js/menu.js"></script>
<link rel="stylesheet" href="public/css/create-post.css">
<link rel="stylesheet" href="public/css/general.css">
<link rel="stylesheet" href="public/css/menu.css">
<link rel="stylesheet" href="public/css/navbar.css">
<link rel="stylesheet" href="public/css/publicaciones.css">

<?php include 'top_navbar.php'; ?>

<?php include 'crear_publicacion.php'; ?>

<?php include 'ver_publicaciones.php'; ?>