<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class UsuarioRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo ??= Database::connection();
    }

    public function findByCodigo(string $codigo): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, codigo, nombre, cargo, area, activo
             FROM usuarios WHERE codigo = :codigo'
        );
        $stmt->execute(['codigo' => $codigo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}