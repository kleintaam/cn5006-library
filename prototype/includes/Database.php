<?php
/**
 * Κλάση για τη σύνδεση με τη βάση δεδομένων.
 */
class Database
{
    private const HOST = 'localhost';
    private const PORT = 8889;
    private const DB_NAME = 'library_db';
    private const USER = 'root';
    private const PASSWORD = 'root';

    private static ?PDO $connection = null;

    /**
     * Επιστρέφει τη σύνδεση PDO.
     *
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . self::HOST . ';port=' . self::PORT . ';dbname=' . self::DB_NAME . ';charset=utf8mb4';

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            self::$connection = new PDO($dsn, self::USER, self::PASSWORD, $options);
        }

        return self::$connection;
    }
}