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

    public static function existeInscripcionActiva(int $eventoId, string $email): bool
    {
        return InscripcionConsulta::existeInscripcionActiva($eventoId, $email);
    }

    public static function reservarConValidacion(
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
