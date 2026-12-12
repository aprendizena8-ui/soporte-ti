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

    public function findActivoParaActualizar(int $id): ?array
    {
       // Bloquea la fila del técnico hasta el commit (serializa asignaciones concurrentes)
       $stmt = $this->pdo->prepare('SELECT id, nombre, activo FROM tecnicos WHERE id = :id FOR UPDATE');
       $stmt->execute(['id' => $id]);
       $row = $stmt->fetch();
       return ($row && (int) $row['activo'] === 1) ? $row : null;
    }

    public function contarActivos(int $id): int
    {
       $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM tickets WHERE tecnico_id = :id AND estado <> 'CERRADO'");
       $stmt->execute(['id' => $id]);
       return (int) $stmt->fetchColumn();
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