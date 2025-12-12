<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name === '') {
        $error = 'El nombre es requerido.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO categories (name, created_at) VALUES (?, ?)');
        $stmt->execute([$name, date('c')]);
        header('Location: list.php'); exit;
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <h1 class="h1">Crear Categoría</h1>
  <div class="card form-row">
    <?php if(!empty($error)): ?><div style="color:#ffb3b3;margin-bottom:12px"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <input class="input" name="name" placeholder="Nombre de la categoría" required>
      <button class="btn" style="margin-top:8px">Crear</button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
