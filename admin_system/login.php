<?php
session_start();
require __DIR__ . '/includes/db.php';


if (isset($_POST['username'])) {
$u = $_POST['username'];
$p = $_POST['password'];


$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$u]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if ($user && password_verify($p, $user['password'])) {
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
header('Location: index.php'); exit;
} else {
$error = 'Credenciales inválidas';
}
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Admin</title>
<link rel="stylesheet" href="assets/login.css">
</head>
<body>
<div style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;">
<div style="width:420px;">
<div class="card">
<h2 style="margin-top:0">Iniciar sesión</h2>
<?php if(!empty($error)): ?><div style="color:#ffb3b3;margin-bottom:12px"><?php echo $error; ?></div><?php endif; ?>
<form method="post">
<input class="input" name="username" placeholder="Usuario" required>
<input class="input" name="password" type="password" placeholder="Contraseña" required>
<button class="btn" style="width:100%;margin-top:8px">Entrar</button>
</form>
<p style="margin-top:12px;color:var(--muted)">Usuario demo: <strong>admin</strong> / <strong>admin123</strong></p>
</div>
</div>
</div>
</body>
</html>