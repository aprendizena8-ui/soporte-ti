<?php
declare(strict_types=1);

namespace App\Validators;

use App\Exceptions\ValidationException;

final class TicketValidator
{
    private const PRIORIDADES = ['Alta', 'Media', 'Baja'];

    /** @return array{usuario_codigo:string, categoria_id:int, descripcion:string, prioridad:string, tecnico_id:int} */
    public function validarCreacion(?array $body): array
    {
        if ($body === null) {
            throw new ValidationException('El cuerpo de la petición debe ser un JSON válido');
        }

        $errores = [];

        $codigo = isset($body['usuario_codigo']) && is_string($body['usuario_codigo'])
            ? trim($body['usuario_codigo']) : '';
        if ($codigo === '' || strlen($codigo) > 20) {
            $errores['usuario_codigo'] = 'El código del usuario es obligatorio (máx. 20 caracteres)';
        }

        $categoria = $body['categoria_id'] ?? null;
        if (!is_int($categoria) || $categoria <= 0) {
            $errores['categoria_id'] = 'La categoría es obligatoria';
        }

        $descripcion = isset($body['descripcion']) && is_string($body['descripcion'])
            ? trim($body['descripcion']) : '';
        $len = mb_strlen($descripcion);
        if ($len < 20 || $len > 1000) {
            $errores['descripcion'] = 'La descripción debe tener entre 20 y 1000 caracteres';
        }

        $prioridad = $body['prioridad'] ?? null;
        if (!is_string($prioridad) || !in_array($prioridad, self::PRIORIDADES, true)) {
            $errores['prioridad'] = 'La prioridad debe ser Alta, Media o Baja';
        }

        $tecnico = $body['tecnico_id'] ?? null;
        if (!is_int($tecnico) || $tecnico <= 0) {
            $errores['tecnico_id'] = 'El técnico es obligatorio';
        }

        if ($errores !== []) {
            throw new ValidationException('Los datos enviados no son válidos', $errores);
        }

        return [
            'usuario_codigo' => $codigo,
            'categoria_id'   => $categoria,
            'descripcion'    => $descripcion,
            'prioridad'      => $prioridad,
            'tecnico_id'     => $tecnico,
        ];
    }
}