<?php

declare(strict_types=1);

namespace Tests\Domain;

use Domain\Video\Title;
use Domain\Video\VideoId;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ValueObjectsTest extends TestCase
{
    #[Test]
    public function video_id_cannot_be_blank(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new VideoId('   ');
    }

    #[Test]
    public function generated_ids_are_valid_unique_uuid_v4(): void
    {
        $first = VideoId::generate();
        $second = VideoId::generate();

        $this->assertSame(
            1,
            preg_match(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
                $first->value()
            )
        );
        $this->assertFalse($first->equals($second));
    }

    #[Test]
    public function equal_video_ids_are_equivalent(): void
    {
        $first = new VideoId('video-123');
        $second = new VideoId('video-123');

        $this->assertTrue($first->equals($second));
    }

    #[Test]
    public function title_cannot_be_empty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Title('   ');
    }

    #[Test]
    public function title_is_trimmed_and_must_respect_maximum_length(): void
    {
        $title = new Title(' Hola ');
        $this->assertSame('Hola', $title->value());

        $this->expectException(InvalidArgumentException::class);
        new Title(str_repeat('a', Title::MAX_LENGTH + 1));
    }

    #[Test]
    public function equal_titles_are_equivalent(): void
    {
        $first = new Title('El meu vídeo');
        $second = new Title('El meu vídeo');

        $this->assertTrue($first->equals($second));
    }
public function test_duration_must_be_positive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Duration(-5);
    }
}