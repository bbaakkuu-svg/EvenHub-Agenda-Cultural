<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/InscripcionDisponibilidad.php';

final class InscripcionRegistrar
{
    public const EVENTO_NO_DISPONIBLE = InscripcionDisponibilidad::EVENTO_NO_DISPONIBLE;
    public const INSCRIPCION_DUPLICADA = InscripcionDisponibilidad::INSCRIPCION_DUPLICADA;
    public const AFORO_INSUFICIENTE = InscripcionDisponibilidad::AFORO_INSUFICIENTE;

    public static function registrar(
        int $eventoId,
        string $nombre,
        string $email,
        string $telefono,
        int $plazas,
        ?string $observaciones
    ): string {
        if ($eventoId < 1 || $plazas < 1 || $plazas > 5) {
            throw new InvalidArgumentException('Los datos de inscripción no son válidos.');
        }

        $pdo = obtenerConexion();
        $pdo->beginTransaction();

        try {
            InscripcionDisponibilidad::verificar($pdo, $eventoId, $email, $plazas);
            $localizador = self::crearLocalizador();
            self::insertar($pdo, $eventoId, $localizador, $nombre, $email, $telefono, $plazas, $observaciones);
            $pdo->commit();

            return $localizador;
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
        ?string $observaciones
    ): void {
        $stmt = $pdo->prepare(
            "INSERT INTO inscripciones
             (evento_id, localizador, nombre_asistente, email_asistente, telefono_asistente, plazas_reservadas, observaciones, estado)
             VALUES (:evento_id, :localizador, :nombre, :email, :telefono, :plazas, :observaciones, 'confirmada')"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':localizador' => $localizador,
            ':nombre' => trim($nombre),
            ':email' => strtolower(trim($email)),
            ':telefono' => trim($telefono),
            ':plazas' => $plazas,
            ':observaciones' => ($observaciones !== null && trim($observaciones) !== '') ? trim($observaciones) : null,
        ]);
    }
}
