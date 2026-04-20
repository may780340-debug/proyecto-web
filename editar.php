<?php
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}


$id = $_GET['id'];

$consulta = mysqli_query($conexion, "SELECT * FROM mensajes WHERE id='$id'");
$datos = mysqli_fetch_assoc($consulta);
?>

<form method="post">
<input type="text" name="nombre" value="<?php echo $datos['nombre']; ?>">
<textarea name="mensaje"><?php echo $datos['mensaje']; ?></textarea>
<button type="submit">Guardar</button>
</form>

<?php
if($_POST){
$nombre = $_POST['nombre'];
$mensaje = $_POST['mensaje'];

mysqli_query($conexion, "UPDATE mensajes SET nombre='$nombre', mensaje='$mensaje' WHERE id='$id'");

header("Location: ver_mensaje.php");
}
?>