<?php

declare(strict_types=1);

namespace App\Exception;

use InvalidArgumentException;

/**
 * Exception thrown when an invalid temperature value is provided.
 *
 * This exception is used to enforce temperature validation boundaries
 * and ensure OWASP-compliant input validation without exposing
 * internal system state.
 */
class InvalidTemperatureException extends InvalidArgumentException
{
}
