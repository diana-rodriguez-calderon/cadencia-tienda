<?php
// Configuración local para XAMPP. Cambia estos valores si tu MySQL usa otros datos.
$host = 'localhost';
$baseDeDatos = 'tienda_cadencia';
$usuario = 'root';
$contrasena = '';
 
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baseDeDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $error) {
    exit('No se pudo conectar con la base de datos. Revisa includes/conexion.php y database.sql.');
}
