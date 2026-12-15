<?php

namespace Domain\Video;
final class Subtitle
{
    public function __construct(
        private string $language,
        private string $fileUrl
    ) {
        if(preg_match('/^[a-z]{2}$/', $language) !== 1) {
            throw new \InvalidArgumentException(
                sprintf('El codi de llengua "%s" no és vàlid. Ha de ser un codi ISO de dues miniscules.', $language)
            );
        }
        if(trim($fileUrl) === '') {
            throw new \InvalidArgumentException('La URL del fitxer de subtítols no pot estar buida.');
        }
    }
public function language(): string
    {
        return $this->language;
    }

    public function fileUrl(): string
    {
        return $this->fileUrl;
    }
}