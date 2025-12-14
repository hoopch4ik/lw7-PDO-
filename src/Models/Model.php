<?php

namespace App\Models;

use App\Databases\MysqlDatabase;
use PDO;
use ReflectionProperty;
use ValueError;

class Model {

    public function __construct() {}


    /**
     * Возвращает имя колонки в бд
     *
     * @return string
     */
    public static function get_model_name(): string {

        $class_name = str_replace('App\\Models\\', '', static::class);

        // Убираем суффикс 'Model'
        if (!str_ends_with($class_name, 'Model')) {
            throw new ValueError('Имя клсса модели должно заканчиваться на "Model" ("UserModel")');
        }
        $model_name = substr($class_name, 0, -5);

        // Преобразуем оставшееся в snake_case
        $snake = preg_replace('/(?<!^)[A-Z]/', '_$0', $model_name);
        return strtolower($snake);
        
    }

    public static function get_hash(string $var) {
        return md5($var.json_encode($_ENV['KEY']));
    }


    /**
     * Вернёт ассоциавтивный массив данных
     *
     * @return void
     */
    public static function findAll($offset=0, $count=50): bool|array {
        MysqlDatabase::getInctance()->connect();

        $conn = MysqlDatabase::getInctance()->getPDO();
        $table_name = self::get_model_name();

        $stmt = $conn->prepare("select * from `$table_name` limit :offset, :count");
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':count', $count, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        MysqlDatabase::getInctance()->disconnect();
        return $data;
    }






    /**
     * Вернёт данные, кроме защищённых,
     * в строковом представлении
     * 
     *
     * @return string
     */
    public function __toString(): string
    {
        return json_encode($this->get_public_vars());
    }

    /**
     * Вернёт данные, кроме защищённых
     *
     * @return array
     */
    public function get_serialize(): array {
        return $this->get_public_vars();
    }

    /**
     * Возвращает ассоциативный список данных,
     * исключая защищённые
     *
     * @return array
     */
    private function get_public_vars(): array {
        $vars = [];
        foreach (get_object_vars($this) as $column => $value) {
            $reflection = new ReflectionProperty(get_class($this), $column);
            if ($reflection->isPublic()) {
                $vars[$column] = $value;
            }
        }
        return $vars;
    }

}