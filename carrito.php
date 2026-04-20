<?php
session_start();

if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

// Crear carrito si no existe
if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

// AGREGAR PRODUCTO
if(isset($_GET['agregar'])){
    $id = $_GET['agregar'];

    if(isset($_SESSION['carrito'][$id])){
        $_SESSION['carrito'][$id]++;
    } else {
        $_SESSION['carrito'][$id] = 1;
    }
}

// ELIMINAR PRODUCTO COMPLETO
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
}

// VACIAR CARRITO
if(isset($_GET['vaciar'])){
    unset($_SESSION['carrito']);
    $_SESSION['carrito'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Carrito</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>🛒 Carrito</h2>

<a href="carrito.php?vaciar=true" class="btn btn-warning mb-3">
🧹 Vaciar carrito
</a>
<a href="Producto.php" class="btn btn-dark mb-3">⬅ Volver</a>

<table class="table table-bordered table-striped bg-white text-center">
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
<th>Acción</th>
</tr>

<?php
$total = 0;

foreach($_SESSION['carrito'] as $id => $cantidad){

    $consulta = mysqli_query($conexion, "SELECT * FROM productos WHERE id=$id");
    $row = mysqli_fetch_assoc($consulta);

    $subtotal = $row['precio'] * $cantidad;

    echo "<tr>
    <td>{$row['nombre']}</td>
    <td>{$cantidad}</td>
    <td>\${$row['precio']}</td>
    <td>\${$subtotal}</td>
    <td>
        <a href='carrito.php?eliminar=$id' class='btn btn-danger btn-sm'>❌</a>
    </td>
    </tr>";

    $total += $subtotal;
}
?>

<tr>
<td colspan="3"><strong>Total</strong></td>
<td><strong>$<?php echo $total; ?></strong></td>
<td></td>
</tr>
</table>
<div class="text-center">
    <a href="finalizar.php" class="btn btn-success mt-3 px-5">
        💵 Finalizar compra
    </a>

</div>

</body>
</html>