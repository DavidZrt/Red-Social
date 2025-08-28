<?php
require_once './models/Usuario.php';

session_start();

$usuarioModel = new Usuario();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['registro'])) {
        $usuarioModel->registrar($_POST['nombre'], $_POST['correo'], $_POST['contrasena']);
        header("Location: index.php?view=login");
        exit;
    }

    if (isset($_POST['login'])) {
        $usuario = $usuarioModel->login($_POST['correo'], $_POST['contrasena']);
        if ($usuario) {
            $_SESSION['usuario'] = $usuario;
            header("Location: index.php?view=home");
            exit;
        } else {
            echo "Credenciales incorrectas";
        }
    }
}

$view = $_GET['view'] ?? 'login';
require "./views/$view.php";
