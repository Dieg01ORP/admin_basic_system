<?php
session_start();
require __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

if (!isset($_GET['id'])) { header('Location: list.php'); exit; }
$id = (int) $_GET['id'];

// evitar que se elimine el propio usuario logueado
if ($id == $_SESSION['user_id']) { header('Location: list.php'); exit; }

$stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
$stmt->execute([$id]);
header('Location: list.php');
exit;
