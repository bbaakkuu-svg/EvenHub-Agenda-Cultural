<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class InscripcionConsulta
{
    /**
     * @return array{total_reservas: int, plazas_reservadas: int}
     */
    public static function obtenerMetricas(): array
    {
        $stmt = obtenerConexion()->query(
            "SELECT
                SUM(CASE WHEN estado = 'confirmada' THEN 1 ELSE 0 END),
                COALESCE(SUM(
                    CASE
                        WHEN estado = 'confirmada'
                          OR (
                              estado = 'pendiente_pago'
                              AND estado_pago = 'pendiente'
                              AND fecha_limite_pago > NOW()
                          )
                        THEN plazas_reservadas
                        ELSE 0
                    END
                ), 0)
             FROM inscripciones"
        );
        $fila = $stmt->fetch(PDO::FETCH_NUM);

        return [
            'total_reservas' => (int) ($fila[0] ?? 0),
            'plazas_reservadas' => (int) ($fila[1] ?? 0),
        ];
    }

    public static function plazasOcupadasPorEvento(int $eventoId): int
    {
        $stmt = obtenerConexion()->prepare(
            "SELECT COALESCE(SUM(plazas_reservadas), 0)
             FROM inscripciones
             WHERE evento_id = :id
               AND (
                    estado = 'confirmada'
                    OR (
                        estado = 'pendiente_pago'
                        AND estado_pago = 'pendiente'
                        AND fecha_limite_pago > NOW()
                    )
               )"
        );
        $stmt->execute([':id' => $eventoId]);

        return (int) $stmt->fetchColumn();
    }

    public static function existeInscripcionActiva(int $eventoId, string $email): bool
    {
        $stmt = obtenerConexion()->prepare(
            "SELECT 1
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

        return (bool) $stmt->fetchColumn();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function obtenerPorLocalizador(string $localizador): ?array
    {
        $localizador = strtoupper(trim($localizador));
        $caducar = obtenerConexion()->prepare(
            "UPDATE inscripciones
             SET estado = 'cancelada', estado_pago = 'caducado'
             WHERE localizador = :localizador
               AND estado = 'pendiente_pago'
               AND estado_pago = 'pendiente'
               AND fecha_limite_pago <= NOW()"
        );
        $caducar->execute([':localizador' => $localizador]);

        $sql = 'SELECT i.*, e.titulo AS evento_titulo, e.fecha AS evento_fecha, e.hora AS evento_hora,
                       e.precio AS evento_precio,
                       COALESCE(i.importe_total, e.precio * i.plazas_reservadas) AS importe_total,
                       c.nombre AS categoria_nombre, c.color_badge,
                       esp.nombre AS espacio_nombre, esp.direccion AS espacio_direccion
                FROM inscripciones i
                JOIN eventos e ON i.evento_id = e.id
                LEFT JOIN categorias c ON e.categoria_id = c.id
                JOIN espacios_municipales esp ON e.espacio_id = esp.id
                WHERE i.localizador = :localizador
                LIMIT 1';

        $stmt = obtenerConexion()->prepare($sql);
        $stmt->execute([':localizador' => $localizador]);
        $inscripcion = $stmt->fetch(PDO::FETCH_ASSOC);

        return $inscripcion ?: null;
    }
}
