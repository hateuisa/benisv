<?php

/**
 * Database — Conexión PDO con patrón Singleton
 *
 * Reemplaza el Database.php anterior (mysqli) por PDO,
 * que es necesario para el patrón de clases del catálogo.
 *
 * Uso: $pdo = Database::conexion();
 */
class Database
{
    private static ?PDO $instancia = null;

    // ── Configuración (igual que tenías) ───────────────────────
    private const HOST = 'localhost';
    private const NOMBRE  = 'beni_bd';     // ← tu BD real
    private const USUARIO = 'root';
    private const CLAVE = '';

    private function __construct() {}

    public static function conexion(): PDO
    {
        if (self::$instancia === null) {
            $dsn = 'mysql:host=' . self::HOST
                . ';dbname=' . self::NOMBRE
                . ';charset=utf8mb4';

            try {
                self::$instancia = new PDO($dsn, self::USUARIO, self::CLAVE, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('Error detallado: ' . $e->getMessage());
            }
        }

        return self::$instancia;
    }
}
