<?php
namespace App\Exceptions;

use Exception;
use Throwable;

class BaseException extends Exception {

    public function __construct(string $message = "Ошибка на сторонке сервера, повторите позже", int $code = 500, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

}