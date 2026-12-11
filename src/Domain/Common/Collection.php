<?php

declare(strict_types=1);

namespace Domain\Common;

use ArrayIterator;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use Traversable;

/**
 * @implements IteratorAggregate<int, object>
 */
abstract class Collection implements Countable, IteratorAggregate
{
    /** @var list<object> */
    protected array $items;

    /** @param list<object> $items */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            if (!$item instanceof ($this->targetClass())) {
                throw new InvalidArgumentException(
                    sprintf('L\'element ha de ser una instància de %s.', $this->targetClass())
                );
            }
        }

        $this->items = array_values($items);
    }

    abstract protected function targetClass(): string;

    /** @return list<object> */
    public function items(): array
    {
        return $this->items;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function count(): int
    {
        return count($this->items);
    }

    /** @return Traversable<int, object> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }
}
