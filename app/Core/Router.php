<?php

namespace App\Core;

/**
 * Ruteador principal de la aplicación.
 * Lee la URL y decide qué controlador y método ejecutar.
 */
class Router
{
    //  Propiedades con valores por defecto 

    /**
     * @var string $controller Controlador por defecto.
     */
    protected $controller = 'App\Controllers\HomeController';

    /**
     * @var string $method Método por defecto.
     */
    protected $method = 'index';

    /**
     * @var array $params Parámetros de la URL.
     */
    protected $params = [];

    /**
     * Constructor del Router.
     * Aquí es donde toda la lógica de ruteo sucede.
     */
    public function __construct()
    {
        // Parsear (analizar) la URL
        $url = $this->parseUrl();

        // Comprobar si el Controlador existe
        // ej. $url[0] = 'libros' -> 'LibrosController'
        // ucwords() pone la primera letra en mayúscula.
        $controllerName = ucwords($url[0] ?? 'Home');
        $controllerFile = '../app/Controllers/' . $controllerName . 'Controller.php';

        if (file_exists($controllerFile)) {
            // Si existe, lo establecemos como el controlador a usar
            $this->controller = 'App\Controllers\\' . $controllerName . 'Controller';
            // Y removemos esta parte de la URL
            unset($url[0]);
        }
        // (Si no existe, simplemente usará el valor por defecto: 'HomeController')

        //  Instanciar el Controlador
        // (Esto solo funciona gracias al autoload de Composer)
        $this->controller = new $this->controller;

        // Comprobar si el Método existe en ese controlador
        // ej. $url[1] = 'crear'
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                // Si el método existe, lo establecemos
                $this->method = $url[1];
                unset($url[1]);
            }
        }
        // (Si no existe, usará el valor por defecto: 'index')

        //  Obtener los Parámetros restantes
        // ej. /libros/editar/5 -> $params = [5]
        $this->params = $url ? array_values($url) : [];

        // ¡Llamar al método del controlador con sus parámetros!
        // Esta es la línea mágica que ejecuta la acción
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Analiza la URL del parámetro 'url' (gracias al .htaccess).
     *
     * @return array La URL desglosada en un array.
     */
    protected function parseUrl()
    {
        if (isset($_GET['url'])) {
            // Limpiamos la URL:
            // rtrim: Quita la / del final (ej. /libros/ -> /libros)
            // filter_var: Sanea la URL (seguridad)
            //  explode: La convierte en array (ej. 'libros/crear' -> ['libros', 'crear'])
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
    }
}