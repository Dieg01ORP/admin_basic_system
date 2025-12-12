<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$products = $pdo->query('SELECT p.id,p.name,p.price,p.stock,c.name as category FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC')->fetchAll(PDO::FETCH_ASSOC);
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <div class="header-row">
    <h1 class="h1">Productos</h1>
    <a class="btn" href="create.php">Nuevo</a>
  </div>

  <div class="card">
    <table class="table">
      <thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td><?php echo number_format($p['price'],2); ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td>
              <a class="btn" href="delete.php?id=<?php echo $p['id']; ?>" onclick="event.preventDefault(); confirmDelete(this.href);">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
