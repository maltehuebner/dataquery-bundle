<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * Ein Request-Parameter hat einen Wert, der sich nicht in den erwarteten Typ
 * umwandeln lässt (z. B. ?size=abc). Das ist ein Fehler des Aufrufers, kein
 * Serverfehler: Symfony antwortet deshalb mit 400 statt 500.
 *
 * Erbt weiter von \InvalidArgumentException, damit bestehende catch-Blöcke greifen.
 */
class InvalidParameterValueException extends \InvalidArgumentException implements HttpExceptionInterface
{
    public function __construct(string $parameterName, string $parameterValue, string $expectedType)
    {
        parent::__construct(sprintf('Parameter "%s" is not a valid %s: "%s"', $parameterName, $expectedType, $parameterValue));
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_BAD_REQUEST;
    }

    public function getHeaders(): array
    {
        return [];
    }
}
