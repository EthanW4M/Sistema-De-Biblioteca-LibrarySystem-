<?php

namespace App\Core;

// Importamos nuestro Singleton de Base de Datos y la clase PDO de PHP
use App\Config\Database;
use PDO;

/**
 * Clase Modelo Base.
 * Se encarga de obtener la conexión a la BD para que
 * todos los modelos que hereden de ella puedan usarla.
 */
abstract class Model
{
    /**
     * @var PDO $db La instancia de la conexión PDO.
     */
    protected $db;

    /**
     * Constructor del Modelo Base.
     * Al crear una instancia de cualquier modelo (ej. new User()),
     * este constructor se ejecuta y obtiene la conexión a la BD.
     */
    public function __construct()
    {
        // Usa nuestro Singleton para obtener la única conexión
        $this->db = Database::getInstance()->getConnection();
    }
}