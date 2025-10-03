<?php
$usuario="admin2";

?>




<?php if ($usuario == "admin"): ?>
<p>Bienvenido, administrador.</p>
<?php else: ?>
<p>Bienvenido, usuario.</p>
<?php endif; ?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Página Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <?php if ($usuario == "admin"): ?>
      <p class="alert alert-success">Bienvenido, administrador.</p>
    <?php else: ?>
      <p class="alert alert-primary">Bienvenido, usuario.</p>
    <?php endif; ?>

    <p class="lead">Esta es una estructura básica usando Bootstrap 5.</p>

    <div class="row">
      <!-- Columna izquierda -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Sección izquierda</h5>
            <p class="card-text">Aquí puedes poner un texto descriptivo, imágenes o cualquier contenido que necesites.</p>
          </div>
        </div>
      </div>

      <!-- Columna derecha -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Sección derecha</h5>
            <ul class="list-group">
              <li class="list-group-item">Elemento 1</li>
              <li class="list-group-item">Elemento 2</li>
              <li class="list-group-item">Elemento 3</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

