<?php
declare(strict_types=1);

final class InscripcionDisponibilidad
{
    public const EVENTO_NO_DISPONIBLE = 1;
    public const INSCRIPCION_DUPLICADA = 2;
    public const AFORO_INSUFICIENTE = 3;

    /**
     * @return array{precio: float, inicio: string}
     */
    public static function verificar(PDO $pdo, int $eventoId, string $email, int $plazas): array
    {
        $evento = self::bloquearEvento($pdo, $eventoId);
        self::caducarReservasVencidas($pdo, $eventoId);
        self::rechazarDuplicado($pdo, $eventoId, $email);
        self::comprobarAforo($pdo, $eventoId, $evento['aforo_total'], $plazas);

        return [
            'precio' => $evento['precio'],
            'inicio' => $evento['inicio'],
        ];
    }

    /**
     * @return array{aforo_total: int, precio: float, inicio: string}
     */
    private static function bloquearEvento(PDO $pdo, int $eventoId): array
    {
        $stmt = $pdo->prepare(
            'SELECT aforo_total, precio, estado, fecha, hora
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

        return [
            'aforo_total' => (int) $evento['aforo_total'],
            'precio' => (float) $evento['precio'],
            'inicio' => $evento['fecha'] . ' ' . ($evento['hora'] ?? '00:00:00'),
        ];
    }

    private static function caducarReservasVencidas(PDO $pdo, int $eventoId): void
    {
        $stmt = $pdo->prepare(
            "UPDATE inscripciones
             SET estado = 'cancelada', estado_pago = 'caducado'
             WHERE evento_id = :evento_id
               AND estado = 'pendiente_pago'
               AND estado_pago = 'pendiente'
               AND fecha_limite_pago <= NOW()"
        );
        $stmt->execute([':evento_id' => $eventoId]);
    }

    private static function rechazarDuplicado(PDO $pdo, int $eventoId, string $email): void
    {
        $stmt = $pdo->prepare(
            "SELECT id
             FROM inscripciones
             WHERE evento_id = :evento_id
               AND email_asistente = :email
               AND (
                    estado = 'confirmada'
                    OR (
                        estado = 'pendiente_pago'
                        AND estado_pago = 'pendiente'
                        AND fecha_limite_pago > NOW()
                    )
               )
             LIMIT 1"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':email' => strtolower(trim($email)),
        ]);

        if ($stmt->fetchColumn() !== false) {
            throw new DomainException(
                'Ya existe una inscripción activa para este evento con ese correo electrónico.',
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
               AND (
                    estado = 'confirmada'
                    OR (
                        estado = 'pendiente_pago'
                        AND estado_pago = 'pendiente'
                        AND fecha_limite_pago > NOW()
                    )
               )"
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
