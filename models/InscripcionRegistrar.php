<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/InscripcionDisponibilidad.php';
require_once __DIR__ . '/InscripcionPago.php';

final class InscripcionRegistrar
{
    public const EVENTO_NO_DISPONIBLE = InscripcionDisponibilidad::EVENTO_NO_DISPONIBLE;
    public const INSCRIPCION_DUPLICADA = InscripcionDisponibilidad::INSCRIPCION_DUPLICADA;
    public const AFORO_INSUFICIENTE = InscripcionDisponibilidad::AFORO_INSUFICIENTE;

    /**
     * @return array{localizador: string, estado: 'pendiente_pago'|'confirmada', estado_pago: 'pendiente'|'no_aplica', fecha_limite_pago: ?string, importe_total: string}
     */
    public static function registrar(
        int $eventoId,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas,
        ?string $observaciones
    ): array {
        if ($eventoId < 1 || $plazas < 1 || $plazas > 5) {
            throw new InvalidArgumentException('Los datos de inscripción no son válidos.');
        }

        $pdo = obtenerConexion();
        $pdo->beginTransaction();

        try {
            $disponibilidad = InscripcionDisponibilidad::verificar($pdo, $eventoId, $email, $plazas);
            $precio = $disponibilidad['precio'];
            $estado = $precio > 0 ? 'pendiente_pago' : 'confirmada';
            $estadoPago = $precio > 0 ? 'pendiente' : 'no_aplica';
            $fechaLimitePago = null;
            if ($precio > 0) {
                $limite = $pdo->prepare(
                    'SELECT LEAST(
                        DATE_ADD(NOW(), INTERVAL ' . InscripcionPago::PLAZO_HORAS . ' HOUR),
                        :inicio_evento
                    )'
                );
                $limite->execute([':inicio_evento' => $disponibilidad['inicio']]);
                $limiteCalculado = $limite->fetchColumn();
                if (!is_string($limiteCalculado) || $limiteCalculado === '') {
                    throw new RuntimeException('No se pudo calcular el plazo de pago de la reserva.');
                }
                $limiteVigente = $pdo->prepare('SELECT :fecha_limite_pago > NOW()');
                $limiteVigente->execute([':fecha_limite_pago' => $limiteCalculado]);
                if ((int) $limiteVigente->fetchColumn() !== 1) {
                    throw new DomainException(
                        'El evento ha comenzado o ya no admite nuevas inscripciones.',
                        InscripcionDisponibilidad::EVENTO_NO_DISPONIBLE
                    );
                }
                $fechaLimitePago = $limiteCalculado;
            }
            $localizador = self::crearLocalizador();
            $importeTotal = round($precio * $plazas, 2);
            self::insertar(
                $pdo,
                $eventoId,
                $localizador,
                $nombre,
                $email,
                $telefono,
                $plazas,
                $observaciones,
                $estado,
                $estadoPago,
                $fechaLimitePago,
                $importeTotal
            );
            $pdo->commit();

            return [
                'localizador' => $localizador,
                'estado' => $estado,
                'estado_pago' => $estadoPago,
                'fecha_limite_pago' => $fechaLimitePago,
                'importe_total' => number_format($importeTotal, 2, '.', ''),
            ];
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    private static function crearLocalizador(): string
    {
        return 'FLK-' . strtoupper(bin2hex(random_bytes(8)));
    }

    private static function insertar(
        PDO $pdo,
        int $eventoId,
        string $localizador,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas,
        ?string $observaciones,
        string $estado,
        string $estadoPago,
        ?string $fechaLimitePago,
        float $importeTotal
    ): void {
        $stmt = $pdo->prepare(
            "INSERT INTO inscripciones
             (evento_id, localizador, nombre_asistente, email_asistente, telefono_asistente,
              plazas_reservadas, observaciones, estado, estado_pago, fecha_limite_pago, importe_total)
             VALUES (:evento_id, :localizador, :nombre, :email, :telefono, :plazas,
                     :observaciones, :estado, :estado_pago, :fecha_limite_pago, :importe_total)"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':localizador' => $localizador,
            ':nombre' => trim($nombre),
            ':email' => strtolower(trim($email)),
            ':telefono' => trim($telefono),
            ':plazas' => $plazas,
            ':observaciones' => ($observaciones !== null && trim($observaciones) !== '') ? trim($observaciones) : null,
            ':estado' => $estado,
            ':estado_pago' => $estadoPago,
            ':fecha_limite_pago' => $fechaLimitePago,
            ':importe_total' => $importeTotal,
        ]);
    }
}
