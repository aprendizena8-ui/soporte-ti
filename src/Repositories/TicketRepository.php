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

    public function siguienteConsecutivo(int $anio): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO consecutivos_ticket (anio, ultimo) VALUES (:anio, 1)
             ON DUPLICATE KEY UPDATE ultimo = LAST_INSERT_ID(ultimo + 1)'
        );
        $stmt->execute(['anio' => $anio]);

        $afectadas = $stmt->rowCount();
        if ($afectadas === 1) {
            return 1;
        }
        return (int) $this->pdo->query('SELECT LAST_INSERT_ID()')->fetchColumn();
    }

    public function insertar(array $d): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO tickets (numero, usuario_id, categoria_id, tecnico_id, descripcion, prioridad, estado, creado_en, vence_en)
             VALUES (:numero, :usuario_id, :categoria_id, :tecnico_id, :descripcion, :prioridad, \'ABIERTO\', :creado_en, :vence_en)'
        );
        $stmt->execute($d);
        return (int) $this->pdo->lastInsertId();
    }

    public function insertarHistorial(int $ticketId, ?string $anterior, string $nuevo, ?int $tecAnt, ?int $tecNue, ?string $obs, string $fecha): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO ticket_historial (ticket_id, estado_anterior, estado_nuevo, tecnico_anterior_id, tecnico_nuevo_id, observacion, creado_en)
             VALUES (:t, :ea, :en, :ta, :tn, :obs, :f)'
        );
        $stmt->execute(['t' => $ticketId, 'ea' => $anterior, 'en' => $nuevo, 'ta' => $tecAnt, 'tn' => $tecNue, 'obs' => $obs, 'f' => $fecha]);
    }

    public function findByNumero(string $numero): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT k.numero, u.nombre AS usuario, c.nombre AS categoria, k.prioridad,
                    t.nombre AS tecnico, k.estado, k.creado_en, k.vence_en
             FROM tickets k
             JOIN usuarios u   ON u.id = k.usuario_id
             JOIN categorias c ON c.id = k.categoria_id
             JOIN tecnicos t   ON t.id = k.tecnico_id
             WHERE k.numero = :numero'
        );
        $stmt->execute(['numero' => $numero]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}