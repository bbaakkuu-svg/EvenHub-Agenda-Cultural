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
            "SELECT COUNT(*), COALESCE(SUM(plazas_reservadas), 0)
             FROM inscripciones
             WHERE estado = 'confirmada'"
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
             WHERE evento_id = :id AND estado = 'confirmada'"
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
               AND estado = 'confirmada'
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
        $sql = 'SELECT i.*, e.titulo AS evento_titulo, e.fecha AS evento_fecha, e.hora AS evento_hora,
                       e.precio AS evento_precio, c.nombre AS categoria_nombre, c.color_badge,
                       esp.nombre AS espacio_nombre, esp.direccion AS espacio_direccion
                FROM inscripciones i
                JOIN eventos e ON i.evento_id = e.id
                LEFT JOIN categorias c ON e.categoria_id = c.id
                JOIN espacios_municipales esp ON e.espacio_id = esp.id
                WHERE i.localizador = :localizador
                LIMIT 1';

        $stmt = obtenerConexion()->prepare($sql);
        $stmt->execute([':localizador' => strtoupper(trim($localizador))]);
        $inscripcion = $stmt->fetch(PDO::FETCH_ASSOC);

        return $inscripcion ?: null;
    }
}
