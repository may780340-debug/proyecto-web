<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<?php
session_start();
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Local (XAMPP)
    $conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
} else {
    // Hosting (InfinityFree)
    $conexion = mysqli_connect("sql201.infinityfree.com", "if0_41697771", "0NSZkzUapm ", "if0_41697771_pollo_roberto");
}

$consulta = mysqli_query($conexion, "SELECT * FROM productos");
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Productos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
padding-top:80px;
background:#f2f2f2;
}

.product-title{
font-weight:bold;
}

.card{
border:none;
border-radius:15px;
overflow:hidden;
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}
.card:hover{
    transform: scale(1.03);
}

.price{
font-size:20px;
font-weight:bold;
color:#c0392b;
}
.card img{
    height: 200px;
    object-fit: cover;
}
.card-body a{
    margin-top: 10px;
}
.row{
    justify-content: center;
}
.card img{
    height: 200px;
    object-fit: cover;
    transition: 0.3s;
}

.card:hover img{
    transform: scale(1.05);
}
</style>

</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
<div class="container">

<a class="navbar-brand fw-bold">Pollo Roberto el Rápido</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
<li class="nav-item"><a class="nav-link" href="Historia.html">Historia</a></li>
<li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
<li class="nav-item">
    <a class="nav-link" href="carrito.php">🛒 Carrito</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="admin_productos.php">⚙️ Panel Admin</a>
</li>
<?php if(isset($_SESSION['admin'])) { ?>
    <li class="nav-item">
        <a class="nav-link text-warning">👤 Admin activo</a>
    </li>
<?php } ?>
</ul>

</div>

</div>
</nav>


<div class="container text-center mb-5">

<h1 class="fw-bold">Nuestros Productos 🍗</h1>
<p class="text-muted">Calidad y frescura todos los días</p>
</div>


<div class="container">

<div class="row g-4">
<?php while($row = mysqli_fetch_assoc($consulta)) { ?>

<div class="col-md-4 col-lg-3">
<div class="card">

<img src="<?php echo $row['imagen']; ?>" class="card-img-top">

<div class="card-body text-center">

<h5 class="product-title"><?php echo $row['nombre']; ?></h5>

<p class="price">$<?php echo $row['precio']; ?></p>

<a href="https://wa.me/18097824665?text=Hola quiero comprar <?php echo $row['nombre']; ?>" 
class="btn btn-success w-100" target="_blank">
Comprar por WhatsApp
</a>
<a href="carrito.php?agregar=<?php echo $row['id']; ?>" 
class="btn btn-primary w-100 mt-2">
Añadir a la compra 🛒
</a>

</div>
</div>
</div>

<?php } ?>

</div>

</div>


<footer class="bg-dark text-white text-center p-4 mt-5">
  <p class="mb-1">© 2026 Pollo Roberto el Rápido</p>
  <p class="mb-0">📍 Esperanza, Valverde | 📞 809-782-4665</p>

  <a href="https://www.google.com/maps?q=19.5690496,-70.9888595" 
     target="_blank" 
     class="btn btn-warning w-100 mt-3">
     📍 Cómo llegar

  </a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>