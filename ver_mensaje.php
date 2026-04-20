<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<?php
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

if(!$conexion){
    die("Error de conexión");
}

$consulta = "SELECT * FROM mensajes ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mensajes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #f2f2f2, #e6e6e6);">

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold">📊 Panel de Mensajes</h2>
  <a href="logout.php" class="btn btn-danger">🔒 Cerrar sesión</a>
</div>
<table>
    <?php
    $total = mysqli_num_rows(mysqli_query($conexion, "SELECT * FROM mensajes WHERE eliminado=0"));
    ?>
    <div class="row mb-4">

  <div class="col-md-4">
    <div class="card text-center p-3 shadow">
      <h5>Total de Mensajes</h5>
      <h2 class="text-primary"><?php echo $total; ?></h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-center p-3 shadow">
      <h5>Mensajes Hoy</h5>
      <h2 class="text-success">
        <?php
        $hoy = date("Y-m-d");
        $consulta = mysqli_query($conexion, "SELECT * FROM mensajes WHERE DATE(fecha)='$hoy'");
        echo mysqli_num_rows($consulta);
        ?>
      </h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-center p-3 shadow">
      <h5>Eliminados</h5>
      <h2 class="text-danger">
        <?php
        $elim = mysqli_query($conexion, "SELECT * FROM mensajes WHERE eliminado=1");
        echo mysqli_num_rows($elim);
        ?>
      </h2>
    </div>
  </div>

</div>
</table>

<table class="table table-hover table-bordered shadow">
    

<thead class="table-dark text-center">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Teléfono</th>
<th>Mensaje</th>
<th>Fecha</th>
<th>Acción</th>
</tr>
</thead>

<tbody class="text-center">

<?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

<tr>
<td><?php echo $fila['id']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['correo']; ?></td>
<td><?php echo $fila['telefono']; ?></td>
<td><?php echo $fila['mensaje']; ?></td>
<td>
<a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">
✏️
</a>

<a href="eliminar.php?id=<?php echo $fila['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('¿Eliminar?')">
🗑️
</a>

<a href="agregar_producto.php" class="btn btn-success mb-3">
➕ Agregar Producto
</a>

</td>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>