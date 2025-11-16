<?php

namespace App\Core;

/**
 * Controlador Base para páginas que REQUIEREN autenticación.
 * Su constructor verifica si el usuario tiene una sesión activa.
 * Si no la tiene, lo redirige al login.
 */
class AuthenticatedController extends Controller
{
    /**
     * Constructor del controlador autenticado.
     * Se ejecuta automáticamente cada vez que se llama
     * a un controlador que herede de esta clase.
     */
    public function __construct()
    {
        // Comprobamos si la variable de sesión 'user_id' NO existe
        if (!isset($_SESSION['user_id'])) {
            
            // Si no existe, significa que el usuario NO está logueado.
            //    Lo redirigimos al login usando el helper de la clase padre.
            $this->redirect('auth/showLogin');
        }
        
        // Si la sesión SÍ existe, el constructor termina
        //    y el flujo de la aplicación continúa normalmente.
    }
}