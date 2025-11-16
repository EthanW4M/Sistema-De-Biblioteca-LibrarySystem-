<?php

namespace App\Controllers;

use App\Core\AuthenticatedController;
use App\Core\Validation;
// ¡Se importan los tres modelos necesarios!
use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use App\Models\Author;

/**
 * Controlador para gestionar los Préstamos.
 * Protegido por AuthenticatedController.
 */
class LoansController extends AuthenticatedController
{
    /**
     * Constructor: Llama al padre para verificar la sesión.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Si es Admin: Muestra TODOS los préstamos.
     * Si es Member: Muestra SÓLO sus préstamos.
     */
    public function index()
    {
        $loanModel = new Loan();

        // ¡LÓGICA DE ROLES!
        if ($_SESSION['user_role'] == 'admin') {
            // El Admin ve todo
            $loans = $loanModel->getAll();
        } else {
            // El Member solo ve lo suyo
            $loans = $loanModel->findByUserId($_SESSION['user_id']);
        }

        $this->view('loans/index', [
            'loans' => $loans
        ]);
    }

    /**
     * Muestra el formulario para registrar un nuevo préstamo.
     */
    public function create()
    {
        $this->checkAdmin();

        $bookModel = new Book();
        $userModel = new User();
        
        // ¡Usamos los métodos correctos!
        $books = $bookModel->getAvailable();
        $users = $userModel->getAll();

        $this->view('loans/create', [
            'books' => $books,
            'users' => $users
        ]);
    }

    /**
     * Procesa el formulario para registrar un nuevo préstamo.
     */
    public function store()
    {
        $this->checkAdmin();

        $data = $_POST;
        
        // Valida
        $validator = new Validation();
        $ruleset = [
            'bookId' => 'required|numeric',
            'userId' => 'required|numeric'
        ];

        // Preparamos los datos para la vista en caso de error
        $bookModel = new Book();
        $userModel = new User();
        $books = $bookModel->getAvailable();
        $users = $userModel->getAll();

        if ($validator->validate($data, $ruleset) === false) {
            // Si falla, volver al formulario con errores
            $this->view('loans/create', [
                'errors' => $validator->getErrors(),
                'old' => $data,
                'books' => $books,
                'users' => $users
            ]);
        } else {
            //  Si es válido, intentar crear el préstamo (con try...catch)
            try {
                $loanModel = new Loan();
                $loanModel->create($data);

                // Redirigir a la lista de préstamos
                $this->redirect('loans/index');

            } catch (\Exception $e) {
                
                // ¡Atrapar el error de "Sin Stock"!
                $errors['form'][] = $e->getMessage(); // "No hay stock..."

                $this->view('loans/create', [
                    'errors' => $errors,
                    'old' => $data,
                    'books' => $books,
                    'users' => $users
                ]);
            }
        }
    }

    /**
     * Marca un préstamo como devuelto.
     * Recibe los IDs desde la URL.
     */
    public function return($loanId, $bookId)
    {
        $this->checkAdmin();

        try {
            // Llama al método del modelo que hace la transacción
            $loanModel = new Loan();
            $loanModel->returnBook($loanId, $bookId);

            //  Si todo sale bien, redirigimos al listado
            $this->redirect('loans/index');

        } catch (\Exception $e) {
            // Si algo falla en la transacción, mostramos el error
            echo "Error al procesar la devolución: " . $e->getMessage();
            echo "<br><a href='{$_ENV['APP_URL']}/public/loans/index'>Volver</a>";
        }
    }

    /**
     * Helper privado para verificar si el usuario es Admin.
     */
    private function checkAdmin()
    {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect(''); // Redirige al home
        }
    }
}