<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validación básica
    if ($username === '' || $password === '') {
        $error = 'Usuario y contraseña son requeridos.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password, fullname, role, created_at) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$username, $hash, $fullname, $role, date('c')]);
        header('Location: list.php'); exit;
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <h1 class="h1">Crear usuario</h1>
  <div class="card form-row">
    <?php if(!empty($error)): ?><div style="color:#ffb3b3;margin-bottom:12px"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <input class="input" name="username" placeholder="Usuario" required>
      <input class="input" name="fullname" placeholder="Nombre completo">
      <input class="input" name="password" type="password" placeholder="Contraseña" required>
      <select class="input" name="role">
        <option value="user">Usuario</option>
        <option value="admin">Administrador</option>
      </select>
      <button class="btn" style="margin-top:8px">Crear</button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
