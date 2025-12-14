<?php
namespace App\Exceptions;


class LengthException extends BaseException {

    public function __construct(string $message = "Длина поля меньше или больше ожидаемой", $code = 401)
    {
        return parent::__construct($message, $code);
    }

}