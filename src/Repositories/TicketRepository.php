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
     * La fila del año queda bloqueada hasta el commit.
     */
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
            'SELECT k.id, k.numero, u.codigo AS usuario_codigo, u.nombre AS usuario, u.cargo, u.area,
                    c.nombre AS categoria, k.descripcion, k.prioridad, t.nombre AS tecnico,
                    k.estado, k.solucion, k.creado_en, k.vence_en, k.cerrado_en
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

    /** @return array{rows: array, total: int} */
    public function listar(array $f, int $page, int $perPage): array
    {
        $where  = [];
        $params = [];

        if ($f['estado'] !== null)    { $where[] = 'k.estado = :estado';       $params['estado']    = $f['estado']; }
        if ($f['prioridad'] !== null) { $where[] = 'k.prioridad = :prioridad'; $params['prioridad'] = $f['prioridad']; }
        if ($f['tecnico'] !== null)   { $where[] = 'k.tecnico_id = :tecnico';  $params['tecnico']   = $f['tecnico']; }
        if ($f['q'] !== null) {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $where[] = '(k.numero LIKE :q1 OR u.nombre LIKE :q2)';
            $params['q1'] = $like;
            $params['q2'] = $like;
        }

        $sqlWhere = $where === [] ? '' : 'WHERE ' . implode(' AND ', $where);
        $from = 'FROM tickets k
                 JOIN usuarios u   ON u.id = k.usuario_id
                 JOIN categorias c ON c.id = k.categoria_id
                 JOIN tecnicos t   ON t.id = k.tecnico_id';

        $stmt = $this->pdo->prepare("SELECT COUNT(*) $from $sqlWhere");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $stmt = $this->pdo->prepare(
            "SELECT k.numero, u.nombre AS usuario, c.nombre AS categoria, k.prioridad,
                    t.nombre AS tecnico, k.estado, k.creado_en, k.vence_en
             $from $sqlWhere
             ORDER BY k.creado_en DESC, k.id DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    public function historialDe(int $ticketId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT h.creado_en, h.estado_anterior, h.estado_nuevo,
                    ta.nombre AS tecnico_anterior, tn.nombre AS tecnico_nuevo, h.observacion
             FROM ticket_historial h
             LEFT JOIN tecnicos ta ON ta.id = h.tecnico_anterior_id
             LEFT JOIN tecnicos tn ON tn.id = h.tecnico_nuevo_id
             WHERE h.ticket_id = :id
             ORDER BY h.creado_en ASC, h.id ASC'
        );
        $stmt->execute(['id' => $ticketId]);
        return $stmt->fetchAll();
    }

    /** Bloquea la fila del ticket hasta el commit. Usar dentro de una transacción. */
    public function bloquearPorNumero(string $numero): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, estado, tecnico_id FROM tickets WHERE numero = :n FOR UPDATE');
        $stmt->execute(['n' => $numero]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function actualizarEstado(int $id, string $estado, ?string $solucion, ?string $cerradoEn): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE tickets SET estado = :e, solucion = COALESCE(:s, solucion), cerrado_en = COALESCE(:c, cerrado_en)
             WHERE id = :id'
        );
        $stmt->execute(['e' => $estado, 's' => $solucion, 'c' => $cerradoEn, 'id' => $id]);
    }

    public function actualizarTecnico(int $id, int $tecnicoId): void
    {
        $stmt = $this->pdo->prepare('UPDATE tickets SET tecnico_id = :tec WHERE id = :id');
        $stmt->execute(['tec' => $tecnicoId, 'id' => $id]);
    }

    /** @return array<string,int> */
    public function conteoPorEstado(): array
    {
        $rows = $this->pdo->query('SELECT estado, COUNT(*) AS total FROM tickets GROUP BY estado')->fetchAll();
        $out = ['ABIERTO' => 0, 'EN CURSO' => 0, 'CERRADO' => 0];
        foreach ($rows as $r) {
            $out[$r['estado']] = (int) $r['total'];
        }
        return $out;
    }

    public function contarVencidos(string $ahora): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM tickets WHERE estado <> 'CERRADO' AND vence_en < :ahora");
        $stmt->execute(['ahora' => $ahora]);
        return (int) $stmt->fetchColumn();
    }
}