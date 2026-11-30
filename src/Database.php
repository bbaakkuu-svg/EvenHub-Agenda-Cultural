<?php
declare(strict_types=1);

/**
 * FLOCK — Agenda Cultural Municipal
 * Módulo centralizado de conexión a base de datos (src/Database.php)
 * 
 * Requisitos DWS RA6 (a, b) y Seguridad:
 * 1. Conexión centralizada mediante PDO (Patrón Singleton).
 * 2. Manejo de errores por excepción: PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION.
 * 3. Modo de fetch asociativo por defecto: PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC.
 * 4. Forzado de codificación UTF-8: utf8mb4 (DSN + INIT_COMMAND).
 * 5. Captura de PDOException: registro técnico en error_log y pantalla amigable al usuario (sin fuga de credenciales).
 */

class Database
{
    private static ?PDO $instance = null;

    /**
     * Retorna la instancia única de conexión PDO.
     *
     * @return PDO Conexión PDO activa.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                require_once __DIR__ . '/../config/config.php';

                if (isset($pdo) && $pdo instanceof PDO) {
                    self::$instance = $pdo;
                } elseif (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
                    self::$instance = $GLOBALS['pdo'];
                } else {
                    foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_CHARSET'] as $constant) {
                        if (!defined($constant)) {
                            throw new RuntimeException('La configuración de base de datos está incompleta.');
                        }
                    }

                    $dsn = 'mysql:host=' . DB_HOST
                        . ';port=' . DB_PORT
                        . ';dbname=' . DB_NAME
                        . ';charset=' . DB_CHARSET;

                    self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
                    ]);
                }
            } catch (Throwable $e) {
                error_log('[FLOCK Database Connection Error] ' . $e->getMessage());
                if (!headers_sent()) {
                    http_response_code(500);
                }
                require __DIR__ . '/../views/errors/database-unavailable.php';
                exit;
            }
        }

        return self::$instance;
    }
}

/**
 * Función global para compatibilidad con todo el proyecto.
 */
function obtenerConexion(): PDO
{
    return Database::getConnection();
}
