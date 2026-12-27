<?php

declare(strict_types=1);

namespace FlipPlay\User;

use FlipPlay\Media\Media;

class User
{
    /** @var Media[] */
    private array $collection = [];

    public function __construct(private string $name)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addToCollection(Media $media): void
    {
        $this->collection[$media->getId()] = $media;
    }

    /**
     * @return Media[]
     */
    public function getCollection(): array
    {
        return array_values($this->collection);
    }
}
