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
$consulta = mysqli_query($conexion, "SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Productos - Pollo Roberto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f2f2; padding-top: 20px; }
.card { border: none; border-radius: 15px; transition: 0.3s; }
.card:hover { transform: scale(1.03); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
img { height: 180px; object-fit: cover; border-radius: 10px; }
</style>
</head>
<body>

<div class="container mt-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">⚙️ Panel de Productos</h2>
    <div>
      <a href="agregar_producto.php" class="btn btn-success me-2">➕ Agregar producto</a>
      <a href="Producto.php" class="btn btn-outline-dark me-2">🍗 Ver tienda</a>
      <a href="cerrar_sesion.php" class="btn btn-danger">🚪 Cerrar sesión</a>
    </div>
  </div>

  <div class="row g-4">
    <?php while ($fila = mysqli_fetch_assoc($consulta)): ?>
    <div class="col-md-4 col-lg-3">
      <div class="card p-3 text-center">
        <img src="<?= htmlspecialchars($fila['imagen']) ?>" class="w-100 mb-2">
        <h5 class="fw-bold"><?= htmlspecialchars($fila['nombre']) ?></h5>
        <p class="text-danger fw-bold">$<?= number_format($fila['precio'], 2) ?></p>
        <a href="editar_producto.php?id=<?= $fila['id'] ?>" class="btn btn-warning w-100 mb-2">✏️ Editar</a>
        <a href="eliminar_producto.php?id=<?= $fila['id'] ?>"
           class="btn btn-danger w-100"
           onclick="return confirm('¿Seguro que quieres eliminar este producto?')">
          🗑️ Eliminar
        </a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

</div>

</body>
</html>