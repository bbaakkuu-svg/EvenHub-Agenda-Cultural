<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class InscripcionPago
{
    public const PLAZO_HORAS = 24;

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function pendientes(): array
    {
        self::caducarVencidas();

        $stmt = obtenerConexion()->query(
            "SELECT i.id, i.localizador, i.nombre_asistente, i.email_asistente,
                    i.telefono_asistente, i.plazas_reservadas, i.fecha_limite_pago,
                    i.importe_total, e.id AS evento_id, e.titulo AS evento_titulo,
                    e.fecha AS evento_fecha, e.hora AS evento_hora
             FROM inscripciones i
             INNER JOIN eventos e ON e.id = i.evento_id
             WHERE i.estado = 'pendiente_pago'
               AND i.estado_pago = 'pendiente'
               AND i.fecha_limite_pago > NOW()
             ORDER BY i.fecha_limite_pago ASC, i.id ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function contarPendientes(): int
    {
        $stmt = obtenerConexion()->query(
            "SELECT COUNT(*)
             FROM inscripciones
             WHERE estado = 'pendiente_pago'
               AND estado_pago = 'pendiente'
               AND fecha_limite_pago > NOW()"
        );

        return (int) $stmt->fetchColumn();
    }

    public static function caducarVencidas(): int
    {
        $stmt = obtenerConexion()->prepare(
            "UPDATE inscripciones
             SET estado = 'cancelada', estado_pago = 'caducado'
             WHERE estado = 'pendiente_pago'
               AND estado_pago = 'pendiente'
               AND fecha_limite_pago <= NOW()"
        );
        $stmt->execute();

        return $stmt->rowCount();
    }

    public static function confirmarPagoPresencial(int $inscripcionId): void
    {
        self::actualizarReservaPendiente($inscripcionId, true);
    }

    public static function cancelarReservaPendiente(int $inscripcionId): void
    {
        self::actualizarReservaPendiente($inscripcionId, false);
    }

    private static function actualizarReservaPendiente(int $inscripcionId, bool $confirmarPago): void
    {
        if ($inscripcionId < 1) {
            throw new InvalidArgumentException('La reserva indicada no es válida.');
        }

        $pdo = obtenerConexion();
        $pdo->beginTransaction();

        try {
            $eventoIdStmt = $pdo->prepare(
                'SELECT evento_id FROM inscripciones WHERE id = :id'
            );
            $eventoIdStmt->execute([':id' => $inscripcionId]);
            $eventoId = $eventoIdStmt->fetchColumn();

            if ($eventoId === false) {
                throw new DomainException('No se encontró la reserva indicada.');
            }

            $eventoStmt = $pdo->prepare(
                'SELECT estado, fecha, hora
                 FROM eventos
                 WHERE id = :id
                 FOR UPDATE'
            );
            $eventoStmt->execute([':id' => (int) $eventoId]);
            $evento = $eventoStmt->fetch(PDO::FETCH_ASSOC);

            if (!$evento) {
                throw new DomainException('El evento de esta reserva ya no existe.');
            }

            $reservaStmt = $pdo->prepare(
                'SELECT estado, estado_pago, fecha_limite_pago,
                        fecha_limite_pago <= NOW() AS pago_vencido
                 FROM inscripciones
                 WHERE id = :id
                 FOR UPDATE'
            );
            $reservaStmt->execute([':id' => $inscripcionId]);
            $reserva = $reservaStmt->fetch(PDO::FETCH_ASSOC);

            if (!$reserva || $reserva['estado'] !== 'pendiente_pago' || $reserva['estado_pago'] !== 'pendiente') {
                throw new DomainException('La reserva ya no está pendiente de pago.');
            }

            if ((int) $reserva['pago_vencido'] === 1) {
                $caducar = $pdo->prepare(
                    "UPDATE inscripciones
                     SET estado = 'cancelada', estado_pago = 'caducado'
                     WHERE id = :id"
                );
                $caducar->execute([':id' => $inscripcionId]);
                $pdo->commit();
                throw new DomainException('El plazo de pago venció y la plaza ya se ha liberado.');
            }

            if ($confirmarPago) {
                $inicioEvento = new DateTimeImmutable($evento['fecha'] . ' ' . ($evento['hora'] ?? '00:00:00'));
                if ($evento['estado'] !== 'activo' || $inicioEvento <= new DateTimeImmutable()) {
                    throw new DomainException('No se puede confirmar el pago de una actividad cerrada.');
                }

                $nuevoEstado = 'confirmada';
                $nuevoEstadoPago = 'pagado';
            } else {
                $nuevoEstado = 'cancelada';
                $nuevoEstadoPago = 'cancelado';
            }

            $actualizar = $pdo->prepare(
                'UPDATE inscripciones
                 SET estado = :estado, estado_pago = :estado_pago
                 WHERE id = :id'
            );
            $actualizar->execute([
                ':estado' => $nuevoEstado,
                ':estado_pago' => $nuevoEstadoPago,
                ':id' => $inscripcionId,
            ]);
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }
}
