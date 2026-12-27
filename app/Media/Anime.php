<?php

declare(strict_types=1);

namespace FlipPlay\Media;

class Anime extends Media
{
    public function __construct(
        string $id,
        string $title,
        int $releaseYear,
        private string $genre,
        private int $episodes,
        private string $aura
    ) {
        parent::__construct($id, $title, $releaseYear);
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function getEpisodes(): int
    {
        return $this->episodes;
    }

    public function getAura(): string
    {
        return $this->aura;
    }

    public function getType(): string
    {
        return 'Anime';
    }

    public function getDetails(): string
    {
        return sprintf(
            "%s (%d)\nTipe: %s\nGenre: %s\nEpisode: %d\nAura: %s",
            $this->getTitle(),
            $this->getReleaseYear(),
            $this->getType(),
            $this->genre,
            $this->episodes,
            $this->aura
        );
    }
}
