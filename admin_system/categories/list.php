<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$cats = $pdo->query('SELECT id, name, created_at FROM categories ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <div class="header-row">
    <h1 class="h1">Categorías</h1>
    <a class="btn" href="create.php">Nueva</a>
  </div>

  <div class="card">
    <table class="table">
      <thead><tr><th>ID</th><th>Nombre</th><th>Creado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach($cats as $c): ?>
          <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo $c['created_at']; ?></td>
            <td>
              <a class="btn" href="delete.php?id=<?php echo $c['id']; ?>" onclick="event.preventDefault(); confirmDelete(this.href);">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
