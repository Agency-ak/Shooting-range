<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('home');
});

Route::get('/eventSelection', function () {
    return Inertia::render('eventSelection', [
        'Events' => [
            [
                'tag' => 'Practice',
                'title' => 'Weekend Practice Session',
                'description' => 'Open practice for all skill levels. Perfect your aim and technique.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '45',
                'image' => 'images/card1.jpg',

            ],
            [
                'tag' => 'Competition',
                'title' => 'Precision Championship',
                'description' => 'Regional precision shooting competition. Test your skills against the best.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '12',
                'image' => 'images/card2.jpg',

            ],
            [
                'tag' => 'Practice',
                'title' => 'VIP Members Night',
                'description' => 'Exclusive evening session for VIP members with premium lane access.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '8',
                'image' => 'images/card3.jpg',

            ],
            [
                'tag' => 'Practice',
                'title' => 'Beginner Training Camp',
                'description' => 'Guided training session for beginners. Learn safety and fundamentals.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '32',
                'image' => 'images/card4.jpg',

            ],
            [
                'tag' => 'Competition',
                'title' => 'Speed Shooting Challenge',
                'description' => 'Fast-paced competition focusing on speed and accuracy.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '18',
                'image' => 'images/card5.jpg',

            ],
            [
                'tag' => 'Practice',
                'title' => 'Corporate Team Building',
                'description' => 'Private group sessions for corporate teams. Build camaraderie through sport.',
                'start_date' => '2026-01-20',
                'end_date' => '2026-01-21',
                'slots' => '25',
                'image' => 'images/card6.jpg',

            ],
        ]
    ]);
});





Route::get('/events', function () {
    return Inertia::render('events');
});
Route::get('/dateSelection', function () {
    return Inertia::render('dateSelection',[
        'Event' => request('Event'),
    ]);
});
