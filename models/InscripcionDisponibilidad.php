<?php
declare(strict_types=1);

final class InscripcionDisponibilidad
{
    public const EVENTO_NO_DISPONIBLE = 1;
    public const INSCRIPCION_DUPLICADA = 2;
    public const AFORO_INSUFICIENTE = 3;

    public static function verificar(PDO $pdo, int $eventoId, string $email, int $plazas): void
    {
        $aforo = self::bloquearEvento($pdo, $eventoId);
        self::rechazarDuplicado($pdo, $eventoId, $email);
        self::comprobarAforo($pdo, $eventoId, $aforo, $plazas);
    }

    private static function bloquearEvento(PDO $pdo, int $eventoId): int
    {
        $stmt = $pdo->prepare(
            'SELECT aforo_total, estado, fecha, hora
             FROM eventos
             WHERE id = :id
             FOR UPDATE'
        );
        $stmt->execute([':id' => $eventoId]);
        $evento = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$evento || $evento['estado'] !== 'activo') {
            throw new DomainException(
                'El evento no está disponible para nuevas inscripciones.',
                self::EVENTO_NO_DISPONIBLE
            );
        }

        $inicio = new DateTimeImmutable($evento['fecha'] . ' ' . ($evento['hora'] ?? '00:00:00'));
        if ($inicio <= new DateTimeImmutable()) {
            throw new DomainException(
                'No se admiten inscripciones para eventos que ya han comenzado.',
                self::EVENTO_NO_DISPONIBLE
            );
        }

        return (int) $evento['aforo_total'];
    }

    private static function rechazarDuplicado(PDO $pdo, int $eventoId, string $email): void
    {
        $stmt = $pdo->prepare(
            "SELECT id
             FROM inscripciones
             WHERE evento_id = :evento_id
               AND email_asistente = :email
               AND estado = 'confirmada'
             LIMIT 1"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':email' => strtolower(trim($email)),
        ]);

        if ($stmt->fetchColumn() !== false) {
            throw new DomainException(
                'Ya existe una inscripción confirmada para este evento con ese correo electrónico.',
                self::INSCRIPCION_DUPLICADA
            );
        }
    }

    private static function comprobarAforo(PDO $pdo, int $eventoId, int $aforo, int $plazas): void
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(plazas_reservadas), 0)
             FROM inscripciones
             WHERE evento_id = :evento_id
               AND estado = 'confirmada'"
        );
        $stmt->execute([':evento_id' => $eventoId]);
        $disponibles = $aforo - (int) $stmt->fetchColumn();

        if ($plazas > $disponibles) {
            throw new DomainException(
                'No quedan suficientes plazas disponibles para completar la inscripción.',
                self::AFORO_INSUFICIENTE
            );
        }
    }
}
