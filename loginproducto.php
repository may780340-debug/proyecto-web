
<?php
session_start();

if(isset($_SESSION['admin'])){
    header("Location: admin_productos.php");
    exit();
}

if (isset($_POST['login'])) {

    if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql312.infinityfree.com", "if0_12345678", "", "if0_12345678_pollo_roberto");
}

    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $consulta = mysqli_query($conexion,
    "SELECT * FROM usuarios WHERE usuario='$usuario' AND clave='$clave'");

    if(mysqli_num_rows($consulta) > 0){
        $_SESSION['admin'] = true;
        header("Location: admin_productos.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh;">

<div class="card p-4 shadow" style="width: 350px; border-radius:15px;">

    <h3 class="text-center mb-3">🔐 Acceso Admin</h3>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="usuario" class="form-control mb-2" placeholder="Usuario" required>
        <input type="password" name="clave" class="form-control mb-3" placeholder="Contraseña" required>

        <button name="login" class="btn btn-dark w-100">Entrar</button>
    </form>

    <a href="producto.php" class="btn btn-outline-secondary w-100 mt-3">
        🍗 Volver a la tienda
    </a>
    <a href="registro.php" class="btn btn-outline-primary w-100 mt-2">
    Crear cuenta
</a>

</div>

</body>
</html>