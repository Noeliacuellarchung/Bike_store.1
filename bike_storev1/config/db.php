<?php
// Datos de la base de datos
$host = 'localhost';     // Dirección del servidor
$db = 'bike_store';      // Nombre de la base de datos
$user = 'root';          // Usuario de la base de datos
$pass = '';              // Contraseña de la base de datos
$charset = 'utf8mb4';    

// Configuración de la cadena de conexión
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // Establecer la conexión con la base de datos usando PDO
    $pdo = new PDO($dsn, $user, $pass);
    
    // Configurar el modo de error de PDO para lanzar excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si la conexión fue exitosa, no hacer nada (puedes agregar mensajes si lo deseas)
} catch (PDOException $e) {
    // Si ocurre un error, se captura y muestra el mensaje
    die("Error de conexión: " . $e->getMessage());
}
?>
