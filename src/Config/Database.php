<?php
/**
 * Configuração de Banco de Dados PDO
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'gestao_alunos');
define('DB_USER', 'root'); // Mude conforme o seu ambiente
define('DB_PASS', '');

class Database {
    private static $instance = null;

    public static function getConnection() {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                die("Erro de conexão com o Banco de Dados: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
