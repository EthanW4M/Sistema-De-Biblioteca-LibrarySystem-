<?php

namespace App\Controllers;

// Importamos la clase Controladora Base
use App\Core\Controller;


/**
 * Controlador para la página principal.
 */
class HomeController extends Controller

{
    /**
     * Muestra la página de bienvenida.
     */
    public function index()
    {
        // Llamamos a nuestro método 'view()' heredado
        // y le pasamos el nombre de la vista que debe cargar.
        $this->view('home/index');
    }
}
