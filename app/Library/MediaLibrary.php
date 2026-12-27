<?php

declare(strict_types=1);

namespace FlipPlay\Library;

use FlipPlay\Media\Media;
use InvalidArgumentException;

class MediaLibrary
{
    /** @var Media[] */
    private array $mediaItems = [];

    public function add(Media $media): void
    {
        if (isset($this->mediaItems[$media->getId()])) {
            throw new InvalidArgumentException(
                sprintf('Media dengan ID "%s" sudah ada di library.', $media->getId())
            );
        }

        $this->mediaItems[$media->getId()] = $media;
    }

    /**
     * @return Media[]
     */
    public function getAll(): array
    {
        return array_values($this->mediaItems);
    }

    /**
     * @return Media[]
     */
    public function searchByTitle(string $keyword): array
    {
        return array_values(array_filter(
            $this->mediaItems,
            static fn (Media $media): bool => stripos($media->getTitle(), $keyword) !== false
        ));
    }

    public function findById(string $id): ?Media
    {
        return $this->mediaItems[$id] ?? null;
    }
}
