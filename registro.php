<?php
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

if($_POST){
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    mysqli_query($conexion,
    "INSERT INTO usuarios(usuario, clave) VALUES('$usuario','$clave')");

    echo "<script>alert('Usuario registrado'); window.location='loginproducto.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">📝 Registro</h3>

<form method="POST">
<input type="text" name="usuario" class="form-control mb-2" placeholder="Usuario" required>
<input type="password" name="clave" class="form-control mb-3" placeholder="Contraseña" required>

<button class="btn btn-dark w-100">Registrarse</button>
</form>

<a href="loginproducto.php" class="btn btn-outline-secondary w-100 mt-2">Volver al login</a>

</div>

</body>
</html>