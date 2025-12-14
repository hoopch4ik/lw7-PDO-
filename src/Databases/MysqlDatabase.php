<?php
namespace App\Databases;

use App\Configs\MysqlDatabaseConfig;
use PDO;
use PDOException;

class MysqlDatabase {
    private static self|null $instance = null;
    
    private PDO|null $pdo;

    private array $config;


    private function __construct() {
        $this->pdo = null;
        $this->config  = [
            'host' => MysqlDatabaseConfig::$host,
            'port' => MysqlDatabaseConfig::$port,
            'user' => MysqlDatabaseConfig::$user,
            'password' => MysqlDatabaseConfig::$password,
            'database' => MysqlDatabaseConfig::$database,
            'charset' => 'utf8mb4',
            'options' => []
        ];
    }
    private function __clone(): void {}
    public function __wakeup(): void {}



    /**
     * Получить instance данного класса
     * (Singleton реализация - существует только один экзумпляр класса на всё приложение)
     *
     * @return MysqlDatabase|null
     */
    public static function getInctance(): MysqlDatabase|null {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Устанавливает соединение с MySql
     *
     * @return void
     */
    public function connect() {
        $dsn = "mysql:host={$this->config['host']};dbname={$this->config['database']};port={$this->config['port']};charset={$this->config['charset']}";
        
        try {
            $this->pdo = new PDO($dsn, $this->config['user'], $this->config['password'], $this->config['options']);
        } catch (PDOException $err) {
            // die('Ошибка соединения с БД');
            die($err);
            // logging $err
        }
    }

    /**
     * Возвращает instance подключение к MySql, иначе null
     * (вызывать после подключения)
     *
     * @return PDO|null
     */
    public function getPDO(): PDO {
        if (!$this->pdo) {
            $this->connect();
            return $this->getPDO();
        }
        
        return $this->pdo;
    }

    /**
     * Закрытие соединения
     *
     * @return void
     */
    public function disconnect() {
        $this->pdo = null;
    }

}