<?php
declare(strict_types=1);

require_once __DIR__ . '/InscripcionConsulta.php';
require_once __DIR__ . '/InscripcionRegistrar.php';

class Inscripcion
{
    /**
     * @return array{total_reservas: int, plazas_reservadas: int}
     */
    public static function obtenerMetricas(): array
    {
        return InscripcionConsulta::obtenerMetricas();
    }

    public static function plazasOcupadasPorEvento(int $eventoId): int
    {
        return InscripcionConsulta::plazasOcupadasPorEvento($eventoId);
    }

    /**
     * @param int $eventoId
     * @param string $nombre
     * @param string $email
     * @param string $telefono
     * @param int $plazas Plazas solicitadas (1 a 5)
     * @param string|null $observaciones
     * @return string Código localizador generado (ej: FLK-0123456789ABCDEF)
     */
    public static function registrar(
        int $eventoId,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas = 1,
        ?string $observaciones = null
    ): string {
        return InscripcionRegistrar::registrar(
            $eventoId,
            $nombre,
            $email,
            $telefono,
            $plazas,
            $observaciones
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function obtenerPorLocalizador(string $localizador): ?array
    {
        return InscripcionConsulta::obtenerPorLocalizador($localizador);
    }
}
