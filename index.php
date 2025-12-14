<?php
require_once './vendor/autoload.php';

/**
 * Загрузка ENV
 */
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, ['.env', '.env.dev']);
$dotenv->load();
/**
 * Загрузка ENV
 */
use App\Configs\MysqlDatabaseConfig;
use App\Models\UserModel;


// Инициализация MysqlDatabaseConfig
new MysqlDatabaseConfig();

try {
    // сохранить
    // UserModel::save(
    //     'Nikita',
    //     'test2@gmail.com',
    //     'qwerty'
    // );

    // Вывод по email
    // $user = UserModel::findByEmail('test@gmail.com');
    // var_dump($user);

    // Вывод всех пользоватлей
    $users = UserModel::findAll();
    var_dump($users);

} catch (Exception $err) {
    die($err);
}
