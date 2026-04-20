<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: loginproducto.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_productos.php");
    exit;
}

if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}
$id = intval($_GET['id']);

$resultado = mysqli_query($conexion, "SELECT imagen FROM productos WHERE id=$id");
if (mysqli_num_rows($resultado) === 0) {
    header("Location: admin_productos.php");
    exit;
}

$fila = mysqli_fetch_assoc($resultado);

mysqli_query($conexion, "DELETE FROM productos WHERE id=$id");

if (!empty($fila['imagen']) && file_exists($fila['imagen'])) {
    unlink($fila['imagen']);
}

header("Location: admin_productos.php");
exit;
?>