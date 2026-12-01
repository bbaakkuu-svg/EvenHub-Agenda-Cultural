<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/conexion.php';

final class EventoPersistencia
{
    /**
     * @param array<string, mixed> $datos
     */
    public static function crear(array $datos): int
    {
        $sql = 'INSERT INTO eventos (categoria_id, espacio_id, titulo, descripcion, fecha, hora, aforo_total, precio, imagen_url, estado)
                VALUES (:categoria_id, :espacio_id, :titulo, :descripcion, :fecha, :hora, :aforo_total, :precio, :imagen_url, :estado)';

        $pdo = obtenerConexion();
        $stmt = $pdo->prepare($sql);
        $stmt->execute(self::normalizarDatos($datos));

        return (int) $pdo->lastInsertId();
    }

    /**
     * @param array<string, mixed> $datos
     */
    public static function actualizar(int $id, array $datos): bool
    {
        $sql = 'UPDATE eventos
                SET categoria_id = :categoria_id, espacio_id = :espacio_id, titulo = :titulo,
                    descripcion = :descripcion, fecha = :fecha, hora = :hora, aforo_total = :aforo_total,
                    precio = :precio, imagen_url = :imagen_url, estado = :estado
                WHERE id = :id';
        $params = self::normalizarDatos($datos);
        $params[':id'] = $id;

        return obtenerConexion()->prepare($sql)->execute($params);
    }

    public static function eliminar(int $id): bool
    {
        $stmt = obtenerConexion()->prepare('DELETE FROM eventos WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    /**
     * @param array<string, mixed> $datos
     * @return array<string, mixed>
     */
    private static function normalizarDatos(array $datos): array
    {
        return [
            ':categoria_id' => (int) $datos['categoria_id'],
            ':espacio_id' => (int) $datos['espacio_id'],
            ':titulo' => trim((string) $datos['titulo']),
            ':descripcion' => trim((string) $datos['descripcion']),
            ':fecha' => (string) $datos['fecha'],
            ':hora' => (string) $datos['hora'],
            ':aforo_total' => (int) $datos['aforo_total'],
            ':precio' => (float) ($datos['precio'] ?? 0.0),
            ':imagen_url' => !empty($datos['imagen_url']) ? trim((string) $datos['imagen_url']) : null,
            ':estado' => $datos['estado'] ?? 'activo',
        ];
    }
}
