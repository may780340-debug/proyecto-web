<?php
session_start();


unset($_SESSION['carrito']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Compra realizada</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4 text-center shadow">
<h2>✅ Compra realizada</h2>
<p>Gracias por su compra 🛒</p>

<a href="producto.php" class="btn btn-dark mt-3">Volver a la tienda</a>
</div>

</body>
</html>