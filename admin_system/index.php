<?php
session_start();
require __DIR__ . '/includes/db.php';
if (!isset($_SESSION['user_id'])) {
header('Location: login.php'); exit;
}


// Contadores
$usersCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$categoriesCount = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$productsCount = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();


include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>


<div class="main">
<div class="header-row">
<div>
<h1 class="h1">Dashboard</h1>
<p class="muted">Resumen rápido del sistema</p>
</div>
<div>
<span>Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
</div>
</div>


<div class="grid">
<div class="card">
<h3>Usuarios</h3>
<p style="font-size:28px;font-weight:700;margin:6px 0"><?php echo $usersCount; ?></p>
<a class="btn" href="/admin_system/users/list.php">Administrar</a>
</div>


<div class="card">
<h3>Categorías</h3>
<p style="font-size:28px;font-weight:700;margin:6px 0"><?php echo $categoriesCount; ?></p>
<a class="btn" href="/admin_system/categories/list.php">Administrar</a>
</div>


<div class="card">
<h3>Productos</h3>
<p style="font-size:28px;font-weight:700;margin:6px 0"><?php echo $productsCount; ?></p>
<a class="btn" href="/admin_system/products/list.php">Administrar</a>
</div>
</div>


</div>


<?php include __DIR__ . '/includes/footer.php'; ?>