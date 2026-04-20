<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}


    if(!$conexion){
        die("Error de conexión: " . mysqli_connect_error());
    }

$nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
$correo = mysqli_real_escape_string($conexion, $_POST['correo']);
$telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
$mensaje = mysqli_real_escape_string($conexion, $_POST['mensaje']);
    
    $sql = "INSERT INTO mensajes (nombre, correo, telefono, mensaje)
            VALUES ('$nombre', '$correo', '$telefono', '$mensaje')";

    
    if(mysqli_query($conexion, $sql)){
        echo "
<div style='text-align:center; margin-top:50px; font-family:Arial;'>
  <h2 style='color:green;'>✅ Mensaje enviado correctamente</h2>
  <a href='contacto.html' style='
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:8px;
  '>Volver</a>
</div>
";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }

    
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido";
}

header("Location: contacto.html");

?>