<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    </style>
</head>
<body>
    <div class="card  create-post-card" role="region" aria-label="Crear Publicación">
        <form method="POST" action="controllers/PublicacionController.php" enctype="multipart/form-data">
            <textarea name="contenido" placeholder="¿Qué estás pensando?" required aria-label="Contenido de la publicación"></textarea>
            <input type="file" name="archivo" accept="image/*,video/*,.pdf,.doc,.docx" aria-label="Adjuntar archivo">
            <button type="submit" name="nueva_publicacion">Publicar</button>
        </form>
    </div>    
</body>
</html>