<?php
declare(strict_types=1);

require_once __DIR__ . '/EventoCatalogo.php';
require_once __DIR__ . '/EventoResumen.php';
require_once __DIR__ . '/EventoPersistencia.php';

class Evento
{
    public static function contarProximosActivos(): int
    {
        return EventoResumen::contarProximosActivos();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function proximos(int $limite = 5): array
    {
        return EventoResumen::proximos($limite);
    }

    /**
     * @return array<int, array{id: int|string, titulo: string, fecha: string}>
     */
    public static function paraMes(int $ano, int $mes): array
    {
        return EventoResumen::paraMes($ano, $mes);
    }

    /**
     * @param int|string|null $categoria ID numérico o slug de la categoría
     * @return array<int, array<string, mixed>>
     */
    public static function obtenerConFiltros(int|string|null $categoria = null, string $q = ''): array
    {
        return EventoCatalogo::obtenerConFiltros($categoria, $q);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function obtenerPorId(int $id): ?array
    {
        return EventoCatalogo::obtenerPorId($id);
    }

    /**
     * @param array<string, mixed> $datos
     */
    public static function crear(array $datos): int
    {
        return EventoPersistencia::crear($datos);
    }

    /**
     * @param array<string, mixed> $datos
     */
    public static function actualizar(int $id, array $datos): bool
    {
        return EventoPersistencia::actualizar($id, $datos);
    }

    public static function eliminar(int $id): bool
    {
        return EventoPersistencia::eliminar($id);
    }
}
