<?php
declare(strict_types=1);

require_once __DIR__ . '/InscripcionConsulta.php';
require_once __DIR__ . '/InscripcionPago.php';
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

    /**
     * @return array{localizador: string, estado: 'pendiente_pago'|'confirmada', estado_pago: 'pendiente'|'no_aplica', fecha_limite_pago: ?string, importe_total: string}
     */
    public static function reservarConValidacion(
        int $eventoId,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas = 1,
        ?string $observaciones = null
    ): array {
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
     * @return array{localizador: string, estado: 'pendiente_pago'|'confirmada', estado_pago: 'pendiente'|'no_aplica', fecha_limite_pago: ?string, importe_total: string}
     */
    public static function registrar(
        int $eventoId,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas = 1,
        ?string $observaciones = null
    ): array {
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

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function pagosPendientes(): array
    {
        return InscripcionPago::pendientes();
    }

    public static function contarPagosPendientes(): int
    {
        return InscripcionPago::contarPendientes();
    }

    public static function confirmarPagoPresencial(int $inscripcionId): void
    {
        InscripcionPago::confirmarPagoPresencial($inscripcionId);
    }

    public static function cancelarReservaPendiente(int $inscripcionId): void
    {
        InscripcionPago::cancelarReservaPendiente($inscripcionId);
    }
}
