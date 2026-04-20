<?php
session_start();

if($_POST){
  $user = $_POST['user'];
  $pass = $_POST['pass'];

  if($user == "admin" && $pass == "1234"){
    $_SESSION['admin'] = true;
    header("Location: ver_mensaje.php");
    exit();
  } else {
    $error = "❌ Datos incorrectos";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: linear-gradient(135deg, #000000, #434343);
}

.login-box{
  background:#fff;
  padding:30px;
  border-radius:15px;
  width:100%;
  max-width:350px;
  box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

h2{
  text-align:center;
  margin-bottom:20px;
}

</style>

</head>

<body>

<div class="login-box">

<h2>🔐 Admin Login</h2>

<?php if(isset($error)){ ?>
<div class="alert alert-danger text-center">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="post">

<input type="text" name="user" placeholder="Usuario" class="form-control mb-3" required>

<input type="password" name="pass" placeholder="Contraseña" class="form-control mb-3" required>

<div class="d-grid gap-2">
  <button type="submit" class="btn btn-primary">Entrar</button>

  <a href="contacto.html" class="btn btn-success">
    📞 Contacto
  </a>

  <a href="https://wa.me/18097824665" target="_blank" class="btn btn-dark">
    💬 WhatsApp
  </a>
</div>

</form>

</div>

</body>
</html>