<?php
require_once __DIR__ . '/../models/Publicacion.php';

session_start();

$publicacionModel = new Publicacion();

// Crear publicación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_publicacion'])) {
    $contenido = trim($_POST['contenido']);
    $archivoNombre = null;
    $tipoArchivo = null;

    if (!empty($_FILES['archivo']['name'])) {
        $archivoNombre = time() . '_' . basename($_FILES['archivo']['name']);
        $rutaDestino = __DIR__ . '/../uploads/' . $archivoNombre;

        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
            $tipoArchivo = mime_content_type($rutaDestino);
        }
    }

    $publicacionModel->crear($_SESSION['usuario']['id_usuario'], $contenido, $archivoNombre, $tipoArchivo);
    header("Location: ../index.php?view=home");
    exit;
}

// Eliminar publicación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_publicacion'])) {
    $id_publicacion = $_POST['eliminar_publicacion'];
    $id_usuario = $_SESSION['usuario']['id_usuario'];

    $publicacionModel->eliminar($id_publicacion, $id_usuario);
    header("Location: ../index.php?view=home");
    exit;
}

// Editar publicación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_publicacion'])) {
    $id_publicacion = $_POST['id_publicacion'];
    $contenido = trim($_POST['contenido']);
    $id_usuario = $_SESSION['usuario']['id_usuario'];

    $publicacionModel->editar($id_publicacion, $id_usuario, $contenido);
    header("Location: ../index.php?view=home");
    exit;
}
