<?php
// includes/db.php
$dbFile = __DIR__ . '/../db/database.sqlite';
if (!file_exists($dbFile)) {
die('Base de datos no encontrada. Ejecuta create_db.php');
}


try {
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
die('Error al conectar DB: ' . $e->getMessage());
}