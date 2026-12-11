<?php

declare(strict_types=1);

namespace Domain\Video;

use DateTimeImmutable;

final class Video
{
    public function __construct(
        private VideoId $id,
        private Title $title,
        private Duration $duration,
        private Status $status,
        private DateTimeImmutable $createdAt,
        private ?DateTimeImmutable $updatedAt,
        private string $image,
        private SubtitleCollection $subtitles
    ) {
    }

    public static function create(
        VideoId $id,
        Title $title,
        Duration $duration,
        string $image,
        SubtitleCollection $subtitles,
        ?DateTimeImmutable $now = null
    ): self {
        $now ??= new DateTimeImmutable();

        return new self(
            $id,
            $title,
            $duration,
            Status::makePublished(),
            $now,
            null,
            $image,
            $subtitles
        );
    }

    public function equals(VideoId $other): bool
    {
        return $this->id->equals($other);
    }
}
