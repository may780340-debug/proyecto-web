<?php

if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

$id = $_GET['id'];

$sql = "UPDATE mensajes SET eliminado = 1 WHERE id='$id'";

mysqli_query($conexion, $sql);

header("Location: ver_mensaje.php");

?>