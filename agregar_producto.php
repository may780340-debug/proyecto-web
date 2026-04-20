<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: loginproducto.php");
    exit;
}

if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

$mensaje = "";
$tipo = "";

if ($_POST) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $precio = floatval($_POST['precio']);

    if (!empty($_FILES['imagen']['name'])) {
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $permitidas)) {
            if (!is_dir("imagenes")) mkdir("imagenes");

            $nombre_archivo = time() . "_" . basename($_FILES['imagen']['name']);
            $ruta = "imagenes/" . $nombre_archivo;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

            mysqli_query($conexion, "INSERT INTO productos (nombre, precio, imagen) VALUES ('$nombre', $precio, '$ruta')");
            $mensaje = "✅ Producto agregado correctamente.";
            $tipo = "success";
        } else {
            $mensaje = "❌ Solo se permiten imágenes JPG, PNG o WEBP.";
            $tipo = "danger";
        }
    } else {
        $mensaje = "❌ Debes subir una imagen.";
        $tipo = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agregar Producto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f2f2; padding-top: 40px; }
.form-card { background: white; border-radius: 15px; padding: 35px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
</style>
</head>
<body>
<div class="container">
  <div class="form-card">
    <h3 class="fw-bold mb-1">➕ Agregar Producto</h3>
    <p class="text-muted mb-4">Completa los datos del nuevo producto</p>

    <?php if ($mensaje): ?>
      <div class="alert alert-<?= $tipo ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Nombre</label>
        <input type="text" name="nombre" class="form-control" placeholder="Ej: Pechuga" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Precio ($)</label>
        <input type="number" name="precio" class="form-control" step="0.01" min="0" placeholder="Ej: 5.00" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-bold">Imagen del producto</label>
        <input type="file" name="imagen" class="form-control" accept="image/*" required>
        <small class="text-muted">Formatos: JPG, PNG, WEBP</small>
      </div>
      <div>
        INSERT INTO productos(nombre, precio, imagen)
      </div>
      <button type="submit" class="btn btn-success w-100 mb-2">💾 Guardar Producto</button>
      <a href="admin_productos.php" class="btn btn-outline-secondary w-100">← Volver al panel</a>
    </form>
  </div>
</div>
</body>
</html>