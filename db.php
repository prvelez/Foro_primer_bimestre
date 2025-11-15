<?php
// Datos de conexión a la base de datos
$host = 'localhost'; // Dirección del servidor MySQL
$dbname = 'login_system'; // Nombre de la base de datos
$username = 'root'; // Usuario de la base de datos (por defecto en XAMPP es "root")
$password = ''; // Contraseña de la base de datos (por defecto en XAMPP es vacío)

try {
    // Establecer la conexión con la base de datos usando PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Configuración de errores de PDO para que se muestre información útil en caso de errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si hay un error en la conexión, se detiene el script y se muestra el error
    die("Error de conexión: " . $e->getMessage());
}
?>
