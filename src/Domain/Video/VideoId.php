<?php

declare(strict_types=1);

namespace Domain\Video;

use InvalidArgumentException;

final class VideoId
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('L\'ID no pot estar buit.');
        }

        $this->value = $value;
    }

    public static function generate(): self
    {
        $bytes = random_bytes(16);

        // Estableix la versió 4 i la variant RFC 4122 del UUID.
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        $hex = bin2hex($bytes);
        $uuid = substr($hex, 0, 8) . '-'
            . substr($hex, 8, 4) . '-'
            . substr($hex, 12, 4) . '-'
            . substr($hex, 16, 4) . '-'
            . substr($hex, 20, 12);

        return new self($uuid);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(VideoId $other): bool
    {
        return $this->value === $other->value;
    }
}
