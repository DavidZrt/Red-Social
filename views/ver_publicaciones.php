<div class="publicaciones-container">
<?php foreach ($publicaciones as $pub): ?>
  <div class="card publicacion-card">
    <div class="publicacion-header">
      <div>
        <strong class="publicacion-autor"><?= htmlspecialchars($pub['nombre']) ?></strong>
        <small class="publicacion-fecha"><?= date("d M Y H:i", strtotime($pub['fecha_creacion'])) ?></small>
      </div>

      <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['id_usuario'] == $pub['id_usuario']): ?>
        <div class="menu-container">
          <button class="menu-btn">⋮</button>
          <div class="menu-dropdown">
            <a href="index.php?view=editar_publicacion&id=<?= $pub['id_publicacion'] ?>">Editar</a>
            <a href="controllers/PublicacionController.php?eliminar=<?= $pub['id_publicacion'] ?>" 
               onclick="return confirm('¿Seguro que quieres eliminar esta publicación?');">
              Eliminar
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>


    <p class="publicacion-contenido texto-limitado"><?= nl2br(htmlspecialchars($pub['contenido'])) ?></p>
    <button class="ver-mas-btn" onclick="toggleTexto(this)">Ver más</button>

    <?php if ($pub['archivo']): ?>
      <div class="publicacion-media">
        <?php if (str_starts_with($pub['tipo_archivo'], 'image/')): ?>
          <img src="uploads/<?= $pub['archivo'] ?>" alt="Imagen adjunta">
        <?php elseif (str_starts_with($pub['tipo_archivo'], 'video/')): ?>
          <video controls>
            <source src="uploads/<?= $pub['archivo'] ?>" type="<?= $pub['tipo_archivo'] ?>">
          </video>
        <?php else: ?>
          <a href="uploads/<?= $pub['archivo'] ?>" class="archivo-link" download>Descargar archivo adjunto</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
