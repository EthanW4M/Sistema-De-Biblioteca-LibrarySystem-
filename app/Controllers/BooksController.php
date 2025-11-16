<?php

namespace App\Controllers;

// ¡Importamos el controlador que nos da la seguridad!
use App\Core\AuthenticatedController;
use App\Core\Validation;
// ¡Importamos AMBOS modelos!
use App\Models\Book;
use App\Models\Author;

/**
 * Controlador para gestionar el CRUD de Libros.
 * Está protegido por el AuthenticatedController.
 */
class BooksController extends AuthenticatedController
{
    /**
     * Constructor: Llama al padre para verificar la sesión.
     */
    public function __construct()
    {
        // ¡Este 'parent::__construct()' es el que activa el "muro" de seguridad!
        parent::__construct();
    }

    /**
     * Muestra la lista de todos los libros (con su autor).
     */
    public function index()
    {
        $bookModel = new Book();
        // El método getAll() de nuestro modelo ya hace el JOIN
        $books = $bookModel->getAll();

        $this->view('books/index', [
            'books' => $books
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo libro.
     * Aquí necesitamos consultar a los autores.
     */
    public function create()
    {
        $this->checkAdmin();

        // Necesitamos obtener todos los autores para el <select>
        $authorModel = new Author();
        $authors = $authorModel->getAll();

        $this->view('books/create', [
            'authors' => $authors // Pasamos los autores a la vista
        ]);
    }

    /**
     * Procesa los datos del formulario de creación.
     * ¡Ahora con validación estricta y manejo de duplicados!
     */
    public function store()
    {
        $this->checkAdmin();

        $data = $_POST;
        
        // Validar (¡con las nuevas reglas!)
        $validator = new Validation();
        
        $ruleset = [
            'title' => 'required',
            // Añadimos minLength:10 y maxLength:13 para el ISBN
            'isbn' => 'required|digits|minLength:10|maxLength:13',
            'stock' => 'required|digits|max:10000',
            'authorId' => 'required|numeric'
        ];

        if ($validator->validate($data, $ruleset) === false) {
            // Si falla la validación de formato, volver al formulario
            $authorModel = new Author();
            $authors = $authorModel->getAll();

            $this->view('books/create', [
                'errors' => $validator->getErrors(),
                'old' => $data,
                'authors' => $authors 
            ]);
        } else {
            // Si es válido, intentar crear el libro (con try...catch)
            try {
                $bookModel = new Book();
                $bookModel->create($data);

                // Redirigir a la lista de libros
                $this->redirect('books/index');

            } catch (\PDOException $e) {
                
                // ¡Atrapar el error de ISBN duplicado!
                if ($e->errorInfo[1] == 1062) {
                    $errors['isbn'][] = 'Este ISBN ya está registrado en la base de datos.';
                    
                    $authorModel = new Author();
                    $authors = $authorModel->getAll();
                    
                    $this->view('books/create', [
                        'errors' => $errors,
                        'old' => $data,
                        'authors' => $authors
                    ]);
                } else {
                    // Si es cualquier otro error de BD, lo lanzamos
                    throw $e;
                }
            }
        }
    }

    /**
     * Muestra el formulario para editar un libro existente.
     * Recibe el ID desde la URL.
     */
    public function edit($id)
    {
        $this->checkAdmin();

        $bookModel = new Book();
        $book = $bookModel->findById($id);

        if ($book) {
            // Si el libro existe, también necesitamos la lista de autores
            $authorModel = new Author();
            $authors = $authorModel->getAll();

            $this->view('books/edit', [
                'book' => $book,
                'authors' => $authors
            ]);
        } else {
            // Si el libro no existe, redirige al listado
            $this->redirect('books/index');
        }
    }

    /**
     * Procesa los datos del formulario de edición.
     * Los datos vienen por POST.
     */
    public function update()
    {
        $this->checkAdmin();

        $data = $_POST;
        
        // Validar (las mismas reglas que 'store')
        $validator = new Validation();
        $ruleset = [
            'title' => 'required',
            'isbn' => 'required|digits|minLength:10|maxLength:13',
            'stock' => 'required|digits|max:10000',
            'authorId' => 'required|numeric'
        ];

        if ($validator->validate($data, $ruleset) === false) {
            // Si falla, volver al formulario de edición con errores
            $bookModel = new Book();
            $book = $bookModel->findById($data['id']);
            $authorModel = new Author();
            $authors = $authorModel->getAll();

            $this->view('books/edit', [
                'errors' => $validator->getErrors(),
                'book' => $book,
                'authors' => $authors
            ]);
        } else {
            // Si es válido, intentar actualizar el libro (con try...catch)
            try {
                $bookModel = new Book();
                $bookModel->update($data['id'], $data);

                // Redirigir a la lista de libros
                $this->redirect('books/index');
            
            } catch (\PDOException $e) {
                // ¡Atrapar el error de ISBN duplicado!
                if ($e->errorInfo[1] == 1062) {
                    $errors['isbn'][] = 'Ese ISBN ya pertenece a otro libro.';
                    
                    // Recargamos los datos para la vista
                    $bookModel = new Book();
                    $book = $bookModel->findById($data['id']);
                    $authorModel = new Author();
                    $authors = $authorModel->getAll();

                    $this->view('books/edit', [
                        'errors' => $errors,
                        'book' => $book,
                        'authors' => $authors
                    ]);
                } else {
                    throw $e;
                }
            }
        }
    }

    /**
     * Elimina un libro.
     * Recibe el ID desde la URL.
     */
    public function destroy($id)
    {
        $this->checkAdmin();

        try {
            // Intentamos eliminar el libro
            $bookModel = new Book();
            $bookModel->delete($id);

            // Si todo sale bien, redirigimos al listado
            $this->redirect('books/index');

        } catch (\PDOException $e) {
            
            // ¡MANEJO DE ERROR!
            // Si el código es 23000, es una violación de FK (el libro tiene préstamos)
            if ($e->getCode() == '23000') {
                // Opcional: pasar un mensaje de error a la vista.
                // Por ahora, solo mostramos un mensaje simple y volvemos.
                echo "Error: No se puede eliminar un libro que tiene préstamos asociados.";
                echo "<br><a href='{$_ENV['APP_URL']}/public/books/index'>Volver</a>";
            } else {
                // Otro error de BD
                throw $e;
            }
        }
    }

    /**
     * Helper privado para verificar si el usuario es Admin.
     * Si no lo es, lo patea al home.
     */
    private function checkAdmin()
    {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect(''); // Redirige al home
        }
    }
}