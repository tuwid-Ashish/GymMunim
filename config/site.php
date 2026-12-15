<?php

/*
 * Stock photos for the public pages, served by Unsplash (free for commercial use,
 * https://unsplash.com/license). Swap these for photos of real customer gyms when you have them.
 */
$photo = fn (string $id, int $width = 1800): string => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$width}&q=75";

return [
    'photos' => [
        'ropes' => $photo('photo-1583500178689-665d1f77e67d'),
        'bench' => $photo('photo-1630065612476-294f637f0248', 1200),
        'row' => $photo('photo-1630065612874-b0c19e95d30c'),
        'press' => $photo('photo-1630065612426-e03d3fec7348', 1400),
        'floor' => $photo('photo-1693214674477-1159bddf1598'),
        'rack' => $photo('photo-1534438327276-14e5300c3a48', 1200),
    ],
];
