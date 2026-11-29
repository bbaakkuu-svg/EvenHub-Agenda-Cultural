<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class EventoResumen
{
    public static function contarActivos(): int
    {
        return (int) obtenerConexion()
            ->query("SELECT COUNT(*) FROM eventos WHERE estado = 'activo'")
            ->fetchColumn();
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
