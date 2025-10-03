<?php
// Array asociativo con la información del producto
$producto = array(
    "imagen" => "https://media.istockphoto.com/id/483960103/es/foto/camiseta-negra-frontal-en-blanco-con-trazado-de-recorte.jpg?s=612x612&w=0&k=20&c=WTtkplvVBMxKTStHvG6rzKlw1G246bJ5apgJcNiFT_Q=", 
    "descripcion" => "Camiseta 100% algodón, color negro.",
    "stock" => 15,
    "precio" => 549844
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <div class="card" style="width: 18rem;">
    <img src="<?php echo $producto['imagen']; ?>" class="card-img-top" alt="Producto">
    <div class="card-body">
      <h5 class="card-title"><?php echo $producto['descripcion']; ?></h5>
      <p class="card-text">
        <strong>Precio:</strong> <?php echo $producto['precio']; ?> € <br>
        <strong>Stock:</strong> <?php echo $producto['stock']; ?> unidades
      </p>
    </div>
  </div>
</div>
</body>
</html>
