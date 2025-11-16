<?php

namespace App\Controllers;

// se importa el Controlador Base (para usar $this->view())
use App\Core\Controller;
// Importa el Modelo de Usuario (lo usaremos pronto para el registro)
use App\Models\User;
// Importa el Validador
use App\Core\Validation;

/**
 * Controlador para la Autenticación.
 * Gestiona el inicio de sesión, registro y cierre de sesión.
 */
class AuthController extends Controller
{
    /**
     * Muestra la vista del formulario de registro.
     */
    public function showRegister()
    {
        // Comprueba si el usuario YA tiene una sesión activa.

        if (isset($_SESSION['user_id'])) {
            // Si ya está logueado, lo redirige al home ('' es la raíz).
            $this->redirect(''); 
        }
        
        // Si no está logueado, le muestra la vista de registro.
        $this->view('auth/register');
    }

    /**
     * Procesa los datos del formulario de registro.
     */
    public function register()
    {
        $errors = [];
        $data = $_POST; // Datos del formulario

        // Validar los datos (Usando nuestro "Bouncer")
        $validator = new Validation();
        $ruleset = [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|minLength:8'
        ];

        if ($validator->validate($data, $ruleset) === false) {
            $errors = $validator->getErrors();
        } else {
            // Verificar email único
            $userModel = new User();
            if ($userModel->findByEmail($data['email'])) {
                $errors['email'][] = 'Este correo electrónico ya está registrado.';
            }
        }

        // Tomar la decisión
        if (!empty($errors)) {
            $this->view('auth/register', [
                'errors' => $errors,
                'old' => $data
            ]);
        } else {
            // crea el usuario
            $userModel = new User();
            $userModel->create($data);

            //redirige al Login
            $this->redirect('auth/showLogin');
        }
    }

     // Muestra la vista del formulario de inicio de sesión.
    public function showLogin()
    {

        // Comprueba si el usuario YA tiene una sesión activa.

        if (isset($_SESSION['user_id'])) {
            // Si ya está logueado, lo redirige al home ('' es la raíz).
            $this->redirect('');
        }
        
        // Si no está logueado, le muestra la vista de login.
        $this->view('auth/login');
    }

    // Procesa los datos del formulario de inicio de sesión.
    public function login()
    {
        $data = $_POST;
        $errors = [];

        // Validacion simple
        if (empty($data['email']) || empty($data['password'])) {
            $errors['form'][] = 'Ambos campos son obligatorios.';
        }

        // Buscar al usuario
        $userModel = new User();
        $user = $userModel->findByEmail($data['email']);

        // Verificar si el usuario existe Y la contraseña es correcta
        if (!$user || !password_verify($data['password'], $user->password)) {
            $errors['form'][] = 'Credenciales incorrectas.';
        }
        
        // Tomar la decisión
        if (!empty($errors)) {
            // Si hay errores, volvemos al login
            $this->view('auth/login', [
                'errors' => $errors
            ]);
        } else {
            // Crea la sesión
            // Guarda solo lo esencial, NUNCA la contraseña.
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['user_role'] = $user->role; 

        // Redirige al "dashboard"
        $this->redirect(''); // Redirige a la raíz del 'public/'
    
            // Redirige al "dashboard" (home por ahora)
            $this->redirect(''); // Redirige a la raíz del 'public/'
        }
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout()
    {
        // Limpia todas las variables de sesión
        session_unset();
        // Destruiye la sesión
        session_destroy();

        // Redirige al login
        $this->redirect('auth/showLogin');
    }
}