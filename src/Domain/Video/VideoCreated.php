<?php

namespace Domain\Video;

use DateTimeImmutable;
use Domain\Common\DomainEvent;
final readonly class VideoCreated implements DomainEvent
{
    public function __construct(

        private string $videoId,
        private DateTimeImmutable $occurredOn=new DateTimeImmutable()
    ) {    }
public function name(): string
    {
        return 'video.created';

    }
public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
    }