<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class TicketRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo ??= Database::connection();
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Debe llamarse DENTRO de una transacción abierta.
     * La fila del año queda bloqueada hasta el commit, así que dos
     * peticiones simultáneas nunca obtienen el mismo consecutivo.
     */
    public function siguienteConsecutivo(int $anio): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO consecutivos_ticket (anio, ultimo) VALUES (:anio, 1)
             ON DUPLICATE KEY UPDATE ultimo = LAST_INSERT_ID(ultimo + 1)'
        );
        $stmt->execute(['anio' => $anio]);

        // Si la fila era nueva, LAST_INSERT_ID() no cambia; el valor es 1.
        $afectadas = $stmt->rowCount(); // 1 = insertó, 2 = actualizó
        if ($afectadas === 1) {
            return 1;
        }
        return (int) $this->pdo->query('SELECT LAST_INSERT_ID()')->fetchColumn();
    }
}