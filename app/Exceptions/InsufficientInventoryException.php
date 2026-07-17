<?php

namespace App\Exceptions;

use Exception;

class InsufficientInventoryException extends Exception
{
    public function __construct(string $product)
    {
        parent::__construct(
            "Insufficient inventory for product '{$product}'."
        );
    }
}