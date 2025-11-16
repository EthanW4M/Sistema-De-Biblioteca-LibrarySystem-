<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Modelo Author.
 * Gestiona las operaciones de la tabla 'authors'.
 */
class Author extends Model
{
    /**
     * Obtiene todos los autores de la base de datos.
     * @return array Un array de objetos de autores.
     */
    public function getAll()
    {
        $sql = "SELECT * FROM authors ORDER BY lastName, firstName";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Busca un autor por su ID.
     * @param int $id El ID del autor.
     * @return mixed Objeto de autor o 'false' si no se encuentra.
     */
    public function findById($id)
    {
        $sql = "SELECT * FROM authors WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Crea un nuevo autor.
     * @param array $data Datos del autor (firstName, lastName)
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function create($data)
    {
        $sql = "INSERT INTO authors (firstName, lastName) VALUES (:firstName, :lastName)";
        $stmt = $this->db->prepare($sql);
        
        $params = [
            'firstName' => $data['firstName'],
            'lastName' => $data['lastName']
        ];
        
        return $stmt->execute($params);
    }

    /**
     * Actualiza un autor existente.
     * @param int $id El ID del autor a actualizar.
     * @param array $data Datos del autor (firstName, lastName)
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function update($id, $data)
    {
        $sql = "UPDATE authors SET firstName = :firstName, lastName = :lastName WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        $params = [
            'id' => $id,
            'firstName' => $data['firstName'],
            'lastName' => $data['lastName']
        ];

        return $stmt->execute($params);
    }

    /**
     * Elimina un autor por su ID.
     * @param int $id El ID del autor a eliminar.
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function delete($id)
    {
        // Nota: Esto fallará si el autor tiene libros asociados,
        // ¡gracias a la restricción 'ON DELETE RESTRICT' que pusimos en la BD!
        // Manejaremos ese error más adelante.
        
        $sql = "DELETE FROM authors WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}