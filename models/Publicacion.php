<?php
require_once __DIR__ . '/../config/db.php';

class Publicacion {
    private $pdo;

    public function __construct() {
        global $pdo;
    }

    public function crear($usuario_id, $contenido, $archivo, $tipo_archivo) {
        $sql = "INSERT INTO publicaciones (id_usuario, contenido, archivo, tipo_archivo) VALUES (?, ?, ?, ?)";
        $stmt = $GLOBALS['pdo']->prepare($sql);
        return $stmt->execute([$usuario_id, $contenido, $archivo, $tipo_archivo]);
    }

    public function obtenerTodas() {
        $sql = "SELECT publicaciones.*, usuarios.nombre 
        FROM publicaciones 
        JOIN usuarios ON publicaciones.id_usuario = usuarios.id_usuario 
        ORDER BY publicaciones.fecha_creacion DESC";

        $stmt = $GLOBALS['pdo']->query($sql);
        return $stmt->fetchAll();
    }

    public function eliminar($id_publicacion, $id_usuario) {
        $sql = "DELETE FROM publicaciones WHERE id_publicacion = ? AND id_usuario = ?";
        $stmt = $GLOBALS['pdo']->prepare($sql);
        return $stmt->execute([$id_publicacion, $id_usuario]);
    }

    public function editar($id_publicacion, $id_usuario, $contenido) {
        $sql = "UPDATE publicaciones SET contenido = ? WHERE id_publicacion = ? AND id_usuario = ?";
        $stmt = $GLOBALS['pdo']->prepare($sql);
        return $stmt->execute([$contenido, $id_publicacion, $id_usuario]);
    }
}
