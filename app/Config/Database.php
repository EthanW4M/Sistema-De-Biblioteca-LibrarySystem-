<?php

namespace App\Config;

use PDO;
use PDOException;

/**
 * Clase para la conexión a la base de datos (Patrón Singleton).
 * Crea la BD si no existe.
 * Crea las tablas si no existen.
 * Inserta un usuario 'admin' por defecto si la tabla está vacía.
 */
class Database
{
    // Propiedades
    private $connection = null;
    private static $instance = null;
    private $host;
    private $dbName;
    private $user;
    private $pass;
    private $charset;

    /**
     * Constructor privado.
     */
    private function __construct()
    {
        // leemos las variables de entorno
        $this->host = $_ENV['DB_HOST'];
        $this->dbName = $_ENV['DB_NAME'];
        $this->user = $_ENV['DB_USER'];
        $this->pass = $_ENV['DB_PASS'];
        $this->charset = 'utf8mb4';

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Preparamos el DSN
        $dsn_with_db = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

        try {
            // Intentamos conectarnos
            $this->connection = new PDO($dsn_with_db, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            // Comprobamos si el error es "Base de datos desconocida" (1049)
            if ($e->getCode() == 1049) {
                try {
                    // Conectamos al servidor (sin dbname)
                    $dsn_without_db = "mysql:host={$this->host};charset={$this->charset}";
                    $tempConnection = new PDO($dsn_without_db, $this->user, $this->pass, $options);
                    
                    // Creamos la base de datos
                    $tempConnection->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbName}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    
                    // Nos reconectamos a la BD ya creada
                    $this->connection = new PDO($dsn_with_db, $this->user, $this->pass, $options);
                } catch (PDOException $e) {
                    throw new PDOException("Error al crear la BD: " . $e->getMessage());
                }
            } else {
                throw $e;
            }
        }

        // Creamos las tablas (si no existen)
        $this->createTables();
        
        // Creamos el usuario admin (si no existe)
        $this->seedAdminUser();
    }

    /**
     * Método estático público (la "puerta" de entrada).
     * @return Database La instancia única de la clase.
     */
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Devuelve el objeto de conexión PDO.
     * @return PDO El objeto de la conexión.
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Ejecuta el script SQL para crear la estructura de tablas.
     */
    private function createTables()
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS authors (...) ...;
            CREATE TABLE IF NOT EXISTS users (...) ...;
            CREATE TABLE IF NOT EXISTS books (...) ...;
            CREATE TABLE IF NOT EXISTS loans (...) ...;
        ";
        
        $sql = "
            CREATE TABLE IF NOT EXISTS `authors` (
              `id` int NOT NULL AUTO_INCREMENT,
              `firstName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
              `lastName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `users` (
              `id` int NOT NULL AUTO_INCREMENT,
              `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
              `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
              `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `role` enum('admin','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
              PRIMARY KEY (`id`),
              UNIQUE KEY `email_UNIQUE` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `books` (
              `id` int NOT NULL AUTO_INCREMENT,
              `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `isbn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `stock` int NOT NULL DEFAULT '1',
              `authorId` int NOT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `isbn` (`isbn`),
              KEY `fk_books_authors_idx` (`authorId`),
              CONSTRAINT `fk_books_authors` FOREIGN KEY (`authorId`) REFERENCES `authors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `loans` (
              `id` int NOT NULL AUTO_INCREMENT,
              `bookId` int NOT NULL,
              `userId` int NOT NULL,
              `loanDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `returnDate` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `fk_loans_books_idx` (`bookId`),
              KEY `fk_loans_users_idx` (`userId`),
              CONSTRAINT `fk_loans_books` FOREIGN KEY (`bookId`) REFERENCES `books` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
              CONSTRAINT `fk_loans_users` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        try {
            $this->connection->exec($sql);
        } catch (PDOException $e) {
            die("Error al crear las tablas: " . $e->getMessage());
        }
    }
    
    /**
     * Inserta un usuario admin por defecto si no existe.
    */
    private function seedAdminUser()
    {
        $adminEmail = 'admin@library.com';
        $adminPassword = 'admin1234';

        try {
            // Comprobar si el admin ya existe
            $sqlCheck = "SELECT COUNT(*) FROM users WHERE email = :email";
            $stmtCheck = $this->connection->prepare($sqlCheck);
            $stmtCheck->execute(['email' => $adminEmail]);
            
            if ($stmtCheck->fetchColumn() == 0) {
                // Si no existe (conteo es 0), lo crea
                $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
                
                $sqlInsert = "INSERT INTO users (name, email, password, role) 
                              VALUES ('Administrador', :email, :password, 'admin')";
                
                $stmtInsert = $this->connection->prepare($sqlInsert);
                $stmtInsert->execute([
                    'email' => $adminEmail,
                    'password' => $hashedPassword
                ]);
            }
            // Si ya existe, no hace nada.
            
        } catch (PDOException $e) {
            // No es un error fatal, pero es bueno saberlo
            die("Error al 'sembrar' el usuario admin: " . $e->getMessage());
        }
    }

    /**
     * Evita que la instancia sea clonada.
     */
    private function __clone() {}
}