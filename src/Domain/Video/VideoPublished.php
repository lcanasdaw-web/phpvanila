<?php

namespace Domain\Video;

use Domain\Common\DomainEvent;
final readonly class VideoPublished implements DomainEvent
{
    public function __construct(
        private string $videoId,
        private DateTimeImmutable $ocurredOn= new DateTimeImmutable(),
    ) {
    }

    public function videoId(): VideoId
    {
        return $this->videoId;
    }

    public function ocurredOn(): DateTimeImmutable
    {
        return $this->ocurredOn;
    }
}