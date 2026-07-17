<?php

namespace App\Exceptions;

use Exception;

class ProductInactiveException extends Exception
{
    protected $message = 'Product is inactive.';
}