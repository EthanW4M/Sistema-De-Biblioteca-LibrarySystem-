<?php
namespace App\Core;

/**
 * Controlador Base para páginas que REQUIEREN ROL DE ADMINISTRADOR.
 *
 * Hereda de AuthenticatedController, por lo que PRIMERO
 * verifica que el usuario esté logueado.
 * DESPUÉS, verifica que el usuario logueado tenga el rol 'admin'.
 */
class AdminController extends AuthenticatedController
{
    public function __construct()
    {
        // Ejecuta el constructor del padre (AuthenticatedController)
        // Esto verifica primero si la sesión EXISTE.
        parent::__construct();
        
        // Ejecuta el nuevo chequeo de ROL
        // Nos aseguramos de que el rol exista y sea 'admin'
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            
            // Si no es 'admin', lo pateamos a la página principal
            // (No le damos ningún mensaje, solo lo sacamos).
            $this->redirect('');
        }
        
        // Si es 'admin', el constructor termina
        //    y la aplicación continúa.
    }
}