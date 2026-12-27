<?php

declare(strict_types=1);

use FlipPlay\Library\MediaLibrary;
use FlipPlay\Media\Anime;
use FlipPlay\User\User;

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Prototype FlipPlay ini hanya dapat dijalankan melalui CLI.\n");
    exit(1);
}

require_once __DIR__ . '/app/Media/Media.php';
require_once __DIR__ . '/app/Media/Anime.php';
require_once __DIR__ . '/app/Library/MediaLibrary.php';
require_once __DIR__ . '/app/User/User.php';

function printMediaList(array $mediaItems): void
{
    foreach ($mediaItems as $index => $media) {
        printf(
            "%d. %s (%d) - %s | Aura: %s\n",
            $index + 1,
            $media->getTitle(),
            $media->getReleaseYear(),
            $media->getGenre(),
            $media->getAura()
        );
    }
}

$library = new MediaLibrary();
$library->add(new Anime('ANM-001', 'Naruto', 2002, 'Action', 220, 'High Energy'));
$library->add(new Anime('ANM-002', 'One Piece', 1999, 'Adventure', 1100, 'Binge Mode'));
$library->add(new Anime('ANM-003', 'Your Name', 2016, 'Romance', 1, 'Melancholy'));

echo "=== FLIPPLAY: SIMULASI BACKEND CLI ===\n\n";

echo "1. Daftar media di library\n";
printMediaList($library->getAll());

echo "\n2. Cari media dengan judul \"one\"\n";
$searchResults = $library->searchByTitle('one');
if ($searchResults === []) {
    echo "Media tidak ditemukan.\n";
} else {
    printMediaList($searchResults);
}

echo "\n3. Detail media dengan ID ANM-003\n";
$selectedMedia = $library->findById('ANM-003');
if ($selectedMedia === null) {
    echo "Media tidak ditemukan.\n";
} else {
    echo $selectedMedia->getDetails() . "\n";
}

echo "\n4. Koleksi pengguna\n";
$user = new User('Habib');
$user->addToCollection($library->findById('ANM-001'));
$user->addToCollection($library->findById('ANM-003'));
printf("Koleksi %s:\n", $user->getName());
printMediaList($user->getCollection());
