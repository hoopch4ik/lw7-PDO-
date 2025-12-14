<?php

namespace App\Models;

use App\Databases\MysqlDatabase;
use App\Exceptions\EmailException;
use App\Exceptions\LengthException;
use App\Exceptions\UniqueException;

class UserModel extends Model {

    public int $id;
    public string $name;
    public string $email;
    protected string $password_hash; // Ещё пример



    public function __construct(
        int $id,
        string $name,
        string $email,
        string $password_hash,
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password_hash = $password_hash;
    }

    /**
     * Вернёт одного существующего пользователя, иначе null
     *
     * @param string $email
     * @return array|null
     */
    public static function findByEmail(string $email): array|null {
        MysqlDatabase::getInctance()->connect();
        $conn = MysqlDatabase::getInctance()->getPDO();

        $table_name = self::get_model_name();
        $stmt = $conn->prepare("select * from $table_name where email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        if (empty($data = $stmt->fetch())) {
            $data = null;
        }
        MysqlDatabase::getInctance()->disconnect();

        return $data;
    }

    private static function beforeSave(
        string $name,
        string $email,
        string $password
    ): array {
        
        // Длина полей
        if (
            mb_strlen($name) <= 3 ||
            mb_strlen($email) <= 3 ||
            mb_strlen($password) <= 3
        ) {
            throw new LengthException('Длина полей name, email, password должна быть больше 3');
        }
        
        // Хэширование пароля с использованием некоторой соли
        $password_hash = self::get_hash($password);

        // Валидация email
        if (!self::is_validate_email($email)) {
            throw new EmailException();
        }

        // Уникальность email
        $exist_user = self::findByEmail($email);
        if ($exist_user) {
            throw new UniqueException('Данный email уже существует');
        }


        return [
            'name' => $name,
            'email' => $email,
            'password_hash' => $password_hash
        ];
    }

    private static function is_validate_email(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function save(
        string $name,
        string $email,
        string $password
    ) {
        $table_name = self::get_model_name();
        $before_save = self::beforeSave(
            $name,
            $email,
            $password
        );
        
        MysqlDatabase::getInctance()->connect();
        $conn = MysqlDatabase::getInctance()->getPDO();

        $stmt = $conn->prepare("insert into $table_name (name, email, password_hash) values (:name, :email, :password_hash)");
        $stmt->bindValue(':name', $before_save['name']);
        $stmt->bindValue(':email', $before_save['email']);
        $stmt->bindValue(':password_hash', $before_save['password_hash']);

        $stmt->execute();

        MysqlDatabase::getInctance()->disconnect();
    }


}