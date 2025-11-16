<?php

namespace App\Models;

// Importa nuestro Modelo Base y la clase PDO
use App\Core\Model;
use PDO;

/**
 * Modelo User.
 * Gestiona las operaciones de la tabla 'users' en la BD.
 */
class User extends Model
{
    /**
     * Busca un usuario en la BD por su dirección de email.
     *
     * @param string $email El email del usuario a buscar.
     * @return mixed Devuelve un objeto de usuario si lo encuentra, o 'false' si no.
     */
    public function findByEmail($email)
    {
        // Preparamos la consulta SQL (¡Usando 'prepared statements'!)
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);

        // Vinculamos los valores
        $stmt->execute(['email' => $email]);

        // Obtenemos el resultado como un objeto
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Crea un nuevo usuario en la base de datos.
     *
     * @param array $data Los datos del usuario (name, email, password)
     * @return bool Devuelve 'true' si la creación fue exitosa, 'false' si falló.
     */
    public function create($data)
    {
        // Nunca guarda contraseñas en texto plano. Las 'hasheamos'.
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        // Prepara la consulta SQL
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $this->db->prepare($sql);

        // Vincula los valores
        $params = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $hashedPassword
        ];

        // Ejecuta y devuelve el resultado (true/false)
        return $stmt->execute($params);
    }

    /**
     * Obtiene todos los usuarios (para los select de préstamos).
     * @return array Un array de objetos de usuario.
     */
    public function getAll()
    {
        $sql = "SELECT id, name, email FROM users ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}