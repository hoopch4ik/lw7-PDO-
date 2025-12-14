<?php
namespace App\Configs;

class MysqlDatabaseConfig
{
    public static string $host;
    public static int $port;
    public static string $user;
    public static string $password;
    public static string $database;

    public function __construct()
    {
        self::$host = (string) $_ENV['HOST'];
        self::$port = (int) $_ENV['PORT'];
        self::$user = (string) $_ENV['USERNAME'];
        self::$password = (string) $_ENV['PASSWORD'];
        self::$database = (string) $_ENV['DATABASE'];
    }
}

