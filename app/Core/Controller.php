<?php

namespace App\Core;

/**
 * Clase Controladora Base.
 * Todos los controladores heredarán de esta clase.
 */
class Controller
{
    /**
     * Carga una vista y le pasa datos.
     * Este método se encarga de incluir el header, el footer
     * y la vista de contenido solicitada.
     *
     * @param string $view El nombre de la vista 
     * @param array $data Los datos a pasar a la vista (opcional)
     */
    public function view($view, $data = [])
    {
        // 1Convertir los datos del array en variables
        // ej. $data = ['nombre' => 'Jose'] se convierte en $nombre = 'Jose'
        extract($data);

        // Definir la ruta al archivo de la vista
        $viewFile = "../views/{$view}.php";

        // 3Comprobar que la vista existe
        if (file_exists($viewFile)) {
            // Incluir el "esqueleto" de la página
            require_once '../views/layouts/header.php';
            require_once $viewFile; // <-- Aquí se carga el contenido principal
            require_once '../views/layouts/footer.php';
        } else {
            // Si la vista no existe, lanza un error
            die("Error: La vista '{$viewFile}' no fue encontrada.");
        }
    }

    /**
     * Redirige al usuario a una nueva URL.
     *
     * @param string $url La URL a la que redirigir (ej. 'auth/login')
     */
    protected function redirect($url)
    {
        // Usa la variable de entorno para construir la URL base
        $location = $_ENV['APP_URL'] . '/public/' . $url;
        
        // Envia el header de redirección
        header('Location: ' . $location);
        // Es importante llamar a 'exit' después de una redirección
        exit;
    }
}