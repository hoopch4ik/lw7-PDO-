<?php
namespace App\Exceptions;

use Throwable;

class UniqueException extends BaseException {

    public function __construct(string $message = "Некоторые поля уже существуют", int $code = 401)
    {
        return parent::__construct($message, $code);
    }

}