<?php

declare(strict_types=1);

namespace Domain\Video;

use InvalidArgumentException;

final class Title
{
    public const MAX_LENGTH = 120;

    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('El títol no pot estar buit.');
        }

        $length = preg_match_all('/./us', $value);

        if ($length === false) {
            throw new InvalidArgumentException('El títol ha de ser una cadena UTF-8 vàlida.');
        }

        if ($length > self::MAX_LENGTH) {
            throw new InvalidArgumentException(
                'El títol no pot superar ' . self::MAX_LENGTH . ' caràcters.'
            );
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(Title $other): bool
    {
        return $this->value === $other->value;
    }
}
