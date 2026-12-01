<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class EventoResumen
{
    public static function contarProximosActivos(): int
    {
        return (int) obtenerConexion()
            ->query("SELECT COUNT(*) FROM eventos WHERE estado = 'activo' AND TIMESTAMP(fecha, hora) > NOW()")
            ->fetchColumn();
    }

    /**
     * @return array<int, array{id: int|string, titulo: string, fecha: string}>
     */
    public static function paraMes(int $ano, int $mes): array
    {
        if ($ano < 1 || $ano > 9999 || $mes < 1 || $mes > 12) {
            throw new InvalidArgumentException('El mes solicitado no es válido.');
        }

        $inicio = new DateTimeImmutable(sprintf('%04d-%02d-01', $ano, $mes));
        $fin = $inicio->modify('+1 month');

        $stmt = obtenerConexion()->prepare(
            "SELECT id, titulo, fecha
             FROM eventos
             WHERE estado != 'cancelado'
               AND fecha >= :inicio
               AND fecha < :fin
             ORDER BY fecha ASC, hora ASC"
        );
        $stmt->execute([
            ':inicio' => $inicio->format('Y-m-d'),
            ':fin' => $fin->format('Y-m-d'),
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function proximos(int $limite = 5): array
    {
        $sql = "SELECT e.id, e.titulo, e.fecha, e.hora, e.aforo_total, e.precio,
                       e.estado, e.imagen_url,
                       c.nombre AS categoria_nombre, c.slug AS categoria_slug,
                       c.color_badge, esp.nombre AS espacio_nombre,
                       COALESCE(SUM(
                           CASE WHEN i.estado = 'confirmada'
                                  OR (
                                      i.estado = 'pendiente_pago'
                                      AND i.estado_pago = 'pendiente'
                                      AND i.fecha_limite_pago > NOW()
                                  )
                                THEN i.plazas_reservadas
                                ELSE 0
                           END
                       ), 0) AS plazas_ocupadas
                FROM eventos e
                INNER JOIN categorias c ON e.categoria_id = c.id
                INNER JOIN espacios_municipales esp ON e.espacio_id = esp.id
                LEFT JOIN inscripciones i ON e.id = i.evento_id
                WHERE e.estado = 'activo'
                  AND TIMESTAMP(e.fecha, e.hora) > NOW()
                GROUP BY e.id, c.id, esp.id
                ORDER BY e.fecha ASC, e.hora ASC
                LIMIT :limite";

        $stmt = obtenerConexion()->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
