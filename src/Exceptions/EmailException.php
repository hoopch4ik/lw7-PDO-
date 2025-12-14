<?php
namespace App\Exceptions;


class EmailException extends BaseException {

    public function __construct(string $message = "Неверное значение email", $code = 401)
    {
        return parent::__construct($message, $code);
    }

}