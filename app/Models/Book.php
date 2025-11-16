<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Modelo Book.
 * Gestiona las operaciones de la tabla 'books'.
 */
class Book extends Model
{
    /**
     * Obtiene TODOS los libros con la información de su autor.
     * ¡Aquí usamos un JOIN!
     * @return array Un array de objetos de libros.
     */
    public function getAll()
    {
        //  La consulta SQL ahora une 'books' y 'authors'
        $sql = "SELECT 
                    books.id, 
                    books.title, 
                    books.isbn, 
                    books.stock,
                    authors.firstName, 
                    authors.lastName
                FROM 
                    books
                INNER JOIN 
                    authors ON books.authorId = authors.id
                ORDER BY 
                    books.title";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene solo los libros que tienen stock disponible.
     * @return array Un array de objetos de libro.
     */
    public function getAvailable()
    {
        $sql = "SELECT id, title, stock FROM books WHERE stock > 0 ORDER BY title";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Busca un libro por su ID, incluyendo datos del autor.
     * @param int $id El ID del libro.
     * @return mixed Objeto de libro o 'false' si no se encuentra.
     */
    public function findById($id)
    {
        $sql = "SELECT 
                    books.id, 
                    books.title, 
                    books.isbn, 
                    books.stock,
                    books.authorId,
                    authors.firstName, 
                    authors.lastName
                FROM 
                    books
                INNER JOIN 
                    authors ON books.authorId = authors.id
                WHERE 
                    books.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Crea un nuevo libro.
     * @param array $data Datos del libro (title, isbn, stock, authorId)
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function create($data)
    {
        $sql = "INSERT INTO books (title, isbn, stock, authorId) 
                VALUES (:title, :isbn, :stock, :authorId)";
        $stmt = $this->db->prepare($sql);
        
        $params = [
            'title' => $data['title'],
            'isbn' => $data['isbn'],
            'stock' => $data['stock'],
            'authorId' => $data['authorId']
        ];
        
        return $stmt->execute($params);
    }

    /**
     * Actualiza un libro existente.
     * @param int $id El ID del libro a actualizar.
     * @param array $data Datos del libro (title, isbn, stock, authorId)
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function update($id, $data)
    {
        $sql = "UPDATE books SET 
                    title = :title, 
                    isbn = :isbn, 
                    stock = :stock, 
                    authorId = :authorId 
                WHERE 
                    id = :id";
        
        $stmt = $this->db->prepare($sql);

        $params = [
            'id' => $id,
            'title' => $data['title'],
            'isbn' => $data['isbn'],
            'stock' => $data['stock'],
            'authorId' => $data['authorId']
        ];

        return $stmt->execute($params);
    }

    /**
     * Elimina un libro por su ID.
     * @param int $id El ID del libro a eliminar.
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function delete($id)
    {
        // Esto fallará si el libro tiene préstamos asociados,
        // gracias a nuestra restricción 'ON DELETE RESTRICT'.
        
        $sql = "DELETE FROM books WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Actualiza solo el stock de un libro.
     * (¡Este será útil para el módulo de Préstamos!)
     *
     * @param int $id El ID del libro.
     * @param int $newStock El nuevo valor del stock.
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function updateStock($id, $newStock)
    {
        $sql = "UPDATE books SET stock = :stock WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['stock' => $newStock, 'id' => $id]);
    }
}