<?php

namespace App\Controllers;

// Hereda de AuthenticatedController
use App\Core\AdminController;
use App\Models\Author;
use App\Core\Validation; // Usa el validador

/**
 * Controlador para gestionar el CRUD de Autores.
 * Está protegido por el AuthenticatedController.
 */
class AuthorsController extends AdminController
{
    /**
     * Constructor: Llama al padre para verificar la sesión.
     */
    public function __construct()
    {
        // ¡Este 'parent::__construct()' es el que activa el muro de seguridad!
        parent::__construct();
    }

    /**
     * Muestra la lista de todos los autores.
     */
    public function index()
    {
        $authorModel = new Author();
        $authors = $authorModel->getAll();

        $this->view('authors/index', [
            'authors' => $authors
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo autor.
     */
    public function create()
    {
        $this->view('authors/create');
    }

    /**
     * Procesa los datos del formulario de creación.
     */
    public function store()
    {
        $data = $_POST;
        
        // Valida
        $validator = new Validation();
        $ruleset = [
            'firstName' => 'required',
            'lastName' => 'required'
        ];

        if ($validator->validate($data, $ruleset) === false) {
            // Si falla, volver al formulario con errores
            $this->view('authors/create', [
                'errors' => $validator->getErrors(),
                'old' => $data
            ]);
        } else {
            // Si es válido, crear el autor
            $authorModel = new Author();
            $authorModel->create($data);

            //  Redirigir a la lista de autores
            $this->redirect('authors/index');
        }
    }

    /**
     * Muestra el formulario para editar un autor existente.
     * Recibe el ID desde la URL.
     */
    public function edit($id)
    {
        $authorModel = new Author();
        $author = $authorModel->findById($id);

        if ($author) {
            // Si el autor existe, muestra la vista 'edit'
            $this->view('authors/edit', [
                'author' => $author
            ]);
        } else {
            // Si el autor no existe, redirige al listado
            $this->redirect('authors/index');
        }
    }

    /**
     * Procesa los datos del formulario de edición.
     * Los datos vienen por POST.
     */
    public function update()
    {
        $data = $_POST;
        
        // Valida (igual que en 'store')
        $validator = new Validation();
        $ruleset = [
            'firstName' => 'required',
            'lastName' => 'required'
        ];

        if ($validator->validate($data, $ruleset) === false) {
            // Si falla, volver al formulario de edición con errores
            $authorModel = new Author();
            $author = $authorModel->findById($data['id']);

            $this->view('authors/edit', [
                'errors' => $validator->getErrors(),
                'author' => $author
            ]);
        } else {
            // Si es válido, actualizar el autor
            $authorModel = new Author();
            $authorModel->update($data['id'], $data);

            // Redirigir a la lista de autores
            $this->redirect('authors/index');
        }
    }

    /**
     * Elimina un autor.
     * Recibe el ID desde la URL.
     */
    public function destroy($id)
    {
        try {
            // Intenta eliminar el autor
            $authorModel = new Author();
            $authorModel->delete($id);

            // Si todo sale bien, redirige al listado
            $this->redirect('authors/index');

        } catch (\PDOException $e) {
            

            if ($e->getCode() == '23000') {
                echo "Error: No se puede eliminar un autor que tiene libros asociados.";
                echo "<br><a href='{$_ENV['APP_URL']}/public/authors/index'>Volver</a>";
            } else {
                // Otro error de BD
                throw $e;
            }
        }
    }
}