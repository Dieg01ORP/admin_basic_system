<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

// Conteo por categoría
$stmt = $pdo->query('SELECT c.name, COUNT(p.id) as total FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <h1 class="h1">Reporte simple</h1>
  <div class="card">
    <h3>Productos por categoría</h3>
    <ul>
      <?php foreach($rows as $r): ?>
        <li><?php echo htmlspecialchars($r['name']); ?>: <strong><?php echo $r['total']; ?></strong></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
