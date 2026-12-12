<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class TecnicoRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo ??= Database::connection();
    }

    /** Técnicos activos con su cantidad de tickets no cerrados, de menor a mayor carga. */
    public function activosConCarga(): array
    {
        $stmt = $this->pdo->query(
            "SELECT t.id, t.nombre, COUNT(k.id) AS carga
             FROM tecnicos t
             LEFT JOIN tickets k ON k.tecnico_id = t.id AND k.estado <> 'CERRADO'
             WHERE t.activo = 1
             GROUP BY t.id, t.nombre
             ORDER BY carga ASC, t.id ASC"
        );
        return $stmt->fetchAll();
    }
}