<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: list.php'); exit; }
$id = (int) $_GET['id'];

// Opcional: eliminar productos asociados o bloquear borrado si existen productos.
// Aquí eliminamos la categoría directamente.
$pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
header('Location: list.php');
exit;
