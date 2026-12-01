<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class EventoCatalogo
{
    /**
     * @param int|string|null $categoria ID numérico o slug de la categoría
     * @return array<int, array<string, mixed>>
     */
    public static function obtenerConFiltros(int|string|null $categoria = null, string $q = ''): array
    {
        $sql = 'SELECT
                    e.id, e.titulo, e.descripcion, e.fecha, e.hora, e.precio,
                    e.aforo_total, e.aforo_total AS aforo,
                    e.imagen_url, e.imagen_url AS imagen, e.estado,
                    c.id AS categoria_id, c.nombre AS categoria_nombre, c.nombre AS categoria,
                    c.slug AS categoria_slug, c.color_badge,
                    esp.id AS espacio_id, esp.nombre AS espacio_nombre, esp.nombre AS lugar, esp.direccion,
                    COALESCE(SUM(CASE
                        WHEN i.estado = "confirmada"
                          OR (
                              i.estado = "pendiente_pago"
                              AND i.estado_pago = "pendiente"
                              AND i.fecha_limite_pago > NOW()
                          )
                        THEN i.plazas_reservadas ELSE 0 END), 0) AS plazas_ocupadas,
                    (e.aforo_total - COALESCE(SUM(CASE
                        WHEN i.estado = "confirmada"
                          OR (
                              i.estado = "pendiente_pago"
                              AND i.estado_pago = "pendiente"
                              AND i.fecha_limite_pago > NOW()
                          )
                        THEN i.plazas_reservadas ELSE 0 END), 0)) AS plazas_disponibles
                FROM eventos e
                INNER JOIN categorias c ON c.id = e.categoria_id
                INNER JOIN espacios_municipales esp ON esp.id = e.espacio_id
                LEFT JOIN inscripciones i ON i.evento_id = e.id
                WHERE e.estado = "activo"';

        $params = [];
        self::agregarFiltroCategoria($sql, $params, $categoria);
        self::agregarFiltroBusqueda($sql, $params, $q);
        $sql .= ' GROUP BY e.id, c.id, esp.id ORDER BY e.fecha ASC, e.hora ASC, e.id ASC';

        $stmt = obtenerConexion()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT
                    e.id, e.titulo, e.descripcion, e.fecha, e.hora, e.precio,
                    e.aforo_total, e.aforo_total AS aforo,
                    e.imagen_url, e.imagen_url AS imagen, e.estado,
                    c.id AS categoria_id, c.nombre AS categoria_nombre, c.nombre AS categoria,
                    c.slug AS categoria_slug, c.color_badge,
                    esp.id AS espacio_id, esp.nombre AS espacio_nombre, esp.nombre AS lugar,
                    esp.direccion, esp.aforo_maximo AS espacio_aforo_maximo,
                    COALESCE(SUM(CASE
                        WHEN i.estado = "confirmada"
                          OR (
                              i.estado = "pendiente_pago"
                              AND i.estado_pago = "pendiente"
                              AND i.fecha_limite_pago > NOW()
                          )
                        THEN i.plazas_reservadas ELSE 0 END), 0) AS plazas_ocupadas,
                    (e.aforo_total - COALESCE(SUM(CASE
                        WHEN i.estado = "confirmada"
                          OR (
                              i.estado = "pendiente_pago"
                              AND i.estado_pago = "pendiente"
                              AND i.fecha_limite_pago > NOW()
                          )
                        THEN i.plazas_reservadas ELSE 0 END), 0)) AS plazas_disponibles
                FROM eventos e
                INNER JOIN categorias c ON c.id = e.categoria_id
                INNER JOIN espacios_municipales esp ON esp.id = e.espacio_id
                LEFT JOIN inscripciones i ON i.evento_id = e.id
                WHERE e.id = :id
                GROUP BY e.id, c.id, esp.id
                LIMIT 1';

        $stmt = obtenerConexion()->prepare($sql);
        $stmt->execute([':id' => $id]);
        $evento = $stmt->fetch(PDO::FETCH_ASSOC);

        return $evento ?: null;
    }

    /**
     * @param array<string, int|string> $params
     */
    private static function agregarFiltroCategoria(string &$sql, array &$params, int|string|null $categoria): void
    {
        if ($categoria === null) {
            return;
        }

        if (is_int($categoria)) {
            $sql .= ' AND e.categoria_id = :categoria';
            $params[':categoria'] = $categoria;
            return;
        }

        $sql .= ' AND c.slug = :categoria_slug';
        $params[':categoria_slug'] = $categoria;
    }

    /**
     * @param array<string, int|string> $params
     */
    private static function agregarFiltroBusqueda(string &$sql, array &$params, string $q): void
    {
        if ($q === '') {
            return;
        }

        $like = '%' . addcslashes($q, '%_\\') . '%';
        $sql .= ' AND (e.titulo LIKE :q1 OR e.descripcion LIKE :q2 OR esp.nombre LIKE :q3 OR c.nombre LIKE :q4)';
        $params[':q1'] = $like;
        $params[':q2'] = $like;
        $params[':q3'] = $like;
        $params[':q4'] = $like;
    }
}
