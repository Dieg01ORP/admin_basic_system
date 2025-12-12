<?php
session_start();
require __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Obtener todos los usuarios
$users = $pdo->query('SELECT id, username, fullname, role, created_at FROM users ORDER BY id DESC')
             ->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">

    <div class="header-row">
        <h1 class="h1">Usuarios</h1>
        <a class="btn" href="create.php">Nuevo</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Nombre completo</th>
                    <th>Rol</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= $u['id']; ?></td>
                    <td><?= htmlspecialchars($u['username']); ?></td>
                    <td><?= htmlspecialchars($u['fullname']); ?></td>
                    <td><?= htmlspecialchars($u['role']); ?></td>
                    <td><?= $u['created_at']; ?></td>
                    <td class="actions">

                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                        <a class="btn btn-small" href="edit.php?id=<?= $u['id']; ?>">Editar</a>
                        <a class="btn btn-small btn-danger" 
                           onclick="return confirm('¿Eliminar este usuario?')" 
                           href="delete.php?id=<?= $u['id']; ?>">
                           Eliminar
                        </a>
                        <?php else: ?>
                        <span class="badge">Tu cuenta</span>
                        <?php endif; ?>

                    </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
