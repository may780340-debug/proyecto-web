<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: loginproducto.php");
    exit();
}


if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

$mensaje = "";
$tipo_alerta = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_productos.php");
    exit();
}

$id = intval($_GET['id']);
$resultado = mysqli_query($conexion, "SELECT * FROM productos WHERE id = $id");

if (mysqli_num_rows($resultado) === 0) {
    header("Location: productos.php");
    exit();
}

$producto = mysqli_fetch_assoc($resultado);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $precio = floatval($_POST['precio']);
    $imagen_nombre = $producto['imagen'];

    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array(strtolower($extension), $extensiones_permitidas)) {
            $imagen_nombre = strtolower(str_replace(' ', '_', $nombre)) . '_' . time() . '.' . $extension;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $imagen_nombre);
        } else {
            $mensaje = "Solo se permiten imágenes JPG, PNG o WEBP.";
            $tipo_alerta = "danger";
        }
    }

    if ($mensaje === "") {
        $sql = "UPDATE productos SET nombre='$nombre', precio=$precio, imagen='$imagen_nombre' WHERE id=$id";
        if (mysqli_query($conexion, $sql)) {
            $mensaje = "✅ Producto actualizado correctamente.";
            $tipo_alerta = "success";
            
            $resultado = mysqli_query($conexion, "SELECT * FROM productos WHERE id = $id");
            $producto = mysqli_fetch_assoc($resultado);
        } else {
            $mensaje = "❌ Error al actualizar: " . mysqli_error($conexion);
            $tipo_alerta = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Producto - Pollo Roberto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f2f2; padding-top: 30px; }
.form-card {
    background: white;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    max-width: 500px;
    margin: auto;
}
.img-preview {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="container">
  <div class="form-card">
    <h3 class="fw-bold mb-1">✏️ Editar Producto</h3>
    <p class="text-muted mb-4">Modifica los datos del producto</p>

    <?php if ($mensaje): ?>
      <div class="alert alert-<?= $tipo_alerta ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    
    <?php if ($producto['imagen']): ?>
      <img src="<?= htmlspecialchars($producto['imagen']) ?>" class="img-preview" alt="Imagen actual">
      <small class="text-muted d-block mb-3">Imagen actual — sube una nueva para reemplazarla</small>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Nombre del producto</label>
        <input type="text" name="nombre" class="form-control"
               value="<?= htmlspecialchars($producto['nombre']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Precio ($)</label>
        <input type="number" name="precio" class="form-control" step="0.01" min="0"
               value="<?= $producto['precio'] ?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-bold">Nueva imagen (opcional)</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
        <small class="text-muted">Deja vacío para conservar la imagen actual</small>
      </div>
      <button type="submit" class="btn btn-warning w-100 mb-2">💾 Guardar Cambios</button>
      <a href="Producto.php" class="btn btn-outline-secondary w-100">← Volver</a>
    </form>
  </div>
</div>

</body>
</html>