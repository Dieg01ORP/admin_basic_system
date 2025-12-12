<?php
// create_db.php
// Ejecutar desde el navegador: http://localhost/admin_system/create_db.php


$dbDir = __DIR__ . '/db';
if (!is_dir($dbDir)) mkdir($dbDir, 0755, true);
$dbFile = $dbDir . '/database.sqlite';


if (file_exists($dbFile)) {
echo "La base de datos ya existe en: db/database.sqlite";
exit;
}


$db = new PDO('sqlite:' . $dbFile);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// Crear tablas
$db->exec("CREATE TABLE users (
id INTEGER PRIMARY KEY AUTOINCREMENT,
username TEXT UNIQUE,
password TEXT,
fullname TEXT,
role TEXT DEFAULT 'user',
created_at TEXT
)");


$db->exec("CREATE TABLE categories (
id INTEGER PRIMARY KEY AUTOINCREMENT,
name TEXT UNIQUE,
created_at TEXT
)");


$db->exec("CREATE TABLE products (
id INTEGER PRIMARY KEY AUTOINCREMENT,
name TEXT,
category_id INTEGER,
price REAL,
stock INTEGER,
created_at TEXT,
FOREIGN KEY(category_id) REFERENCES categories(id)
)");


// Usuario admin
$adminPass = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $db->prepare('INSERT INTO users (username, password, fullname, role, created_at) VALUES (?, ?, ?, ?, ?)');
$stmt->execute(['admin', $adminPass, 'Administrador', 'admin', date('c')]);


// Datos de ejemplo
$stmt = $db->prepare('INSERT INTO categories (name, created_at) VALUES (?, ?)');
$stmt->execute(['Bebidas', date('c')]);
$stmt->execute(['Snacks', date('c')]);
$stmt->execute(['Dulces', date('c')]);


$stmt = $db->prepare('INSERT INTO products (name, category_id, price, stock, created_at) VALUES (?, ?, ?, ?, ?)');
$stmt->execute(['Coca Cola', 1, 1.50, 20, date('c')]);
$stmt->execute(['Papas Fritas', 2, 2.00, 15, date('c')]);
$stmt->execute(['Chocolate', 3, 0.99, 30, date('c')]);


echo "Base de datos creada correctamente. Usuario admin / contraseña: admin123";