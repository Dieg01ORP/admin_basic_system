<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$cats = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = (int) $_POST['category_id'];
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];

    if ($name === '') {
        $error = 'El nombre es requerido.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO products (name, category_id, price, stock, created_at) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $category, $price, $stock, date('c')]);
        header('Location: list.php'); exit;
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
  <h1 class="h1">Crear Producto</h1>
  <div class="card form-row">
    <?php if(!empty($error)): ?><div style="color:#ffb3b3;margin-bottom:12px"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <input class="input" name="name" placeholder="Nombre del producto" required>
      <select class="input" name="category_id" required>
        <?php foreach($cats as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <input class="input" name="price" type="number" step="0.01" placeholder="Precio" required>
      <input class="input" name="stock" type="number" placeholder="Stock" required>
      <button class="btn" style="margin-top:8px">Crear</button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
