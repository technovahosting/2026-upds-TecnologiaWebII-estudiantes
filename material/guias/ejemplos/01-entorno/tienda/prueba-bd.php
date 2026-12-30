<?php
// Guía 1: comprueba que PHP se conecta a la base «tienda» de MariaDB.
// Con XAMPP recién instalado el usuario es root y la contraseña está vacía.
$host = '127.0.0.1';
$puerto = 3306;
$base = 'tienda';

try {
    $pdo = new PDO("mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4", 'root', '');
    $total = $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
    echo "Conexión correcta. La tabla productos tiene $total registros.";
} catch (PDOException $e) {
    echo 'No se pudo conectar: ' . $e->getMessage();
}
