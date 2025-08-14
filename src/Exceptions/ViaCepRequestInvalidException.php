<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Exceptions;

class ViaCepRequestInvalidException extends ViaCepException
{
    public function __construct($message = "")
    {
        parent::__construct(
            "Ops, a error ocurried when tried to make request: " . $message,
            500,
            $this
        );
    }
}