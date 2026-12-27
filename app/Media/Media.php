<?php

declare(strict_types=1);

namespace FlipPlay\Media;

abstract class Media
{
    public function __construct(
        private string $id,
        private string $title,
        private int $releaseYear
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    abstract public function getType(): string;

    abstract public function getDetails(): string;
}
