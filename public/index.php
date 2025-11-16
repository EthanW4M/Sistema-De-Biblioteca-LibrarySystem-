<?php
// Iniciar la sesión
session_start();

// Cargar el Autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Cargar las Variables de Entorno (.env)
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Importar la clase Router
use App\Core\Router;

// Instanciar el Ruteador
// (El constructor del Router hará todo el trabajo)
try {
    new Router();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
