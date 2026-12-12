<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Repositories\UsuarioRepository;

final class UsuarioService
{
    public function __construct(private UsuarioRepository $usuarios) {}

    public function obtenerPorCodigo(string $codigo): array
    {
        $codigo = trim($codigo);
        $usuario = ($codigo === '' || strlen($codigo) > 20)
            ? null
            : $this->usuarios->findByCodigo($codigo);

        if ($usuario === null) {
            throw new NotFoundException('El usuario solicitante no existe');
        }

        return [
            'id'     => (int) $usuario['id'],
            'codigo' => $usuario['codigo'],
            'nombre' => $usuario['nombre'],
            'cargo'  => $usuario['cargo'],
            'area'   => $usuario['area'],
            'activo' => (bool) $usuario['activo'],
        ];
    }
}