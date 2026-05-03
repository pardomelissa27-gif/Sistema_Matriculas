<?php
class Conectar {
    public static function conexion() {
        // Configura los datos de tu servidor XAMPP
        $host = "localhost";
        $db_name = "tu_base_de_datos"; // <--- CAMBIA ESTO por el nombre real de tu BD
        $usuario = "root";
        $password = ""; // Por defecto en XAMPP está vacío
        $charset = "utf8";

        try {
            // Configuración de la cadena de conexión (DSN)
            $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
            
            // Opciones para el manejo de errores y fetch por defecto
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $pdo = new PDO($dsn, $usuario, $password, $opciones);
            return $pdo;

        } catch (PDOException $e) {
            // Si hay un error, lo muestra de forma limpia
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>