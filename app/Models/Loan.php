<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Modelo Loan.
 * Gestiona las operaciones de la tabla 'loans'.
 */
class Loan extends Model
{
    /**
     * Obtiene TODOS los préstamos (activos y devueltos).
     * Hacemos JOIN con 3 tablas: loans, users, books.
     * @return array Un array de objetos de préstamos.
     */
    public function getAll()
    {
        $sql = "SELECT 
                    loans.id,
                    loans.loanDate,
                    loans.returnDate,
                    users.name AS userName,
                    books.title AS bookTitle,
                    books.id AS bookId 
                FROM 
                    loans
                INNER JOIN 
                    users ON loans.userId = users.id
                INNER JOIN 
                    books ON loans.bookId = books.id
                ORDER BY 
                    loans.loanDate DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Crea un nuevo préstamo.
     * ¡Este método usa una TRANSACCIÓN!
     *
     * @param array $data (bookId, userId)
     * @return bool 'true' si fue exitoso, 'false' si falló.
     * @throws \Exception Si no hay stock.
     */
    public function create($data)
    {
        //  Iniciar la transacción
        $this->db->beginTransaction();

        try {
            //  Comprobar el stock (con bloqueo de fila para seguridad)
            // 'FOR UPDATE' bloquea la fila del libro para que
            // nadie más pueda modificar su stock mientras estamos aquí.
            $sqlStock = "SELECT stock FROM books WHERE id = :bookId FOR UPDATE";
            $stmtStock = $this->db->prepare($sqlStock);
            $stmtStock->execute(['bookId' => $data['bookId']]);
            $book = $stmtStock->fetch(PDO::FETCH_OBJ);

            if ($book->stock <= 0) {
                // Si no hay stock, deshacemos todo y lanzamos un error
                $this->db->rollBack();
                throw new \Exception("No hay stock disponible para este libro.");
            }

            //  Si hay stock, restar 1
            $sqlStockUpdate = "UPDATE books SET stock = stock - 1 WHERE id = :bookId";
            $stmtStockUpdate = $this->db->prepare($sqlStockUpdate);
            $stmtStockUpdate->execute(['bookId' => $data['bookId']]);

            //  Crear el registro del préstamo
            $sqlLoan = "INSERT INTO loans (bookId, userId) VALUES (:bookId, :userId)";
            $stmtLoan = $this->db->prepare($sqlLoan);
            $stmtLoan->execute([
                'bookId' => $data['bookId'],
                'userId' => $data['userId']
            ]);

            //  ¡Todo salió bien! Confirmamos los cambios
            $this->db->commit();
            return true;

        } catch (\Exception $e) {
            //  Si algo falló (el chequeo de stock, el update, o el insert),
            //    deshacemos TODOS los cambios de esta transacción.
            $this->db->rollBack();
            // Volvemos a lanzar la excepción para que el Controlador la atrape
            throw $e;
        }
    }

    /**
     * Marca un préstamo como devuelto y restaura el stock.
     * ¡Este método también usa una TRANSACCIÓN!
     *
     * @param int $loanId El ID del préstamo a devolver.
     * @param int $bookId El ID del libro que se está devolviendo.
     * @return bool 'true' si fue exitoso, 'false' si falló.
     */
    public function returnBook($loanId, $bookId)
    {
        // Iniciar la transacción
        $this->db->beginTransaction();

        try {
            //  Marcar el préstamo como devuelto (poniendo la fecha actual)
            $sqlLoan = "UPDATE loans SET returnDate = NOW() 
                        WHERE id = :loanId AND returnDate IS NULL"; // Seguridad
            $stmtLoan = $this->db->prepare($sqlLoan);
            $stmtLoan->execute(['loanId' => $loanId]);

            //  Suma 1 al stock del libro
            $sqlStock = "UPDATE books SET stock = stock + 1 WHERE id = :bookId";
            $stmtStock = $this->db->prepare($sqlStock);
            $stmtStock->execute(['bookId' => $bookId]);

            //  ¡Todo bien! Confirmamos
            $this->db->commit();
            return true;

        } catch (\Exception $e) {
            //  Si algo falla, deshacemos todo
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene todos los préstamos de UN usuario específico.
     * @param int $userId El ID del usuario.
     * @return array Un array de objetos de préstamos.
     */
    public function findByUserId($userId)
    {
        $sql = "SELECT 
                    loans.id,
                    loans.loanDate,
                    loans.returnDate,
                    users.name AS userName,
                    books.title AS bookTitle,
                    books.id AS bookId 
                FROM 
                    loans
                INNER JOIN 
                    users ON loans.userId = users.id
                INNER JOIN 
                    books ON loans.bookId = books.id
                WHERE 
                    loans.userId = :userId
                ORDER BY 
                    loans.loanDate DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}