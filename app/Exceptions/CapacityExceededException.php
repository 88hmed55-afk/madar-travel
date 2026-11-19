<?php

namespace App\Exceptions;

use RuntimeException;

final class CapacityExceededException extends RuntimeException
{
    public function __construct(public readonly int $departureId, public readonly int $requested)
    {
        parent::__construct("Requested {$requested} seats exceed the available capacity for departure {$departureId}.");
    }
}
