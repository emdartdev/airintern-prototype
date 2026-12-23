<?php

/*
| The sample student, by role. PLACEHOLDERS.
| watched: how many lessons are done, counted from the first.
| work: state of each assignment in order: todo | submitted | review | changes | approved.
| due: days from today for assignments that are not approved.
*/

$finished = [
    'sabre-master-class' => ['watched' => 24, 'work' => ['approved', 'approved', 'approved', 'approved'], 'certificate' => 'TKA-7K2M-94QX'],
    'visa-processing' => ['watched' => 12, 'work' => ['approved', 'approved', 'approved'], 'certificate' => 'TKA-3TPW-8HLC'],
    'travel-accounting' => ['watched' => 3, 'work' => ['approved', 'todo', 'todo'], 'due' => [1 => 5, 2 => 19]],
];

return [
    'enrolments' => [
        'student' => [
            'sabre-master-class' => ['watched' => 14, 'work' => ['approved', 'changes', 'review', 'todo'], 'due' => [1 => 2, 3 => 12]],
            'visa-processing' => ['watched' => 2, 'work' => ['submitted', 'todo', 'todo'], 'due' => [1 => 9, 2 => 23]],
        ],
        'completed' => $finished,
        'affiliate' => $finished,
    ],
    'buyer' => ['email' => 'student@example.com', 'phone' => '01700000000'], // printed on videos, ebooks and files
    'classes' => ['reissue-refund-day'], // master classes bought
    'events' => ['first-job-in-ticketing', 'sabre-or-amadeus'], // webinars joined
    'devices' => [['name' => 'Chrome, Windows', 'days' => 0], ['name' => 'Chrome, Android', 'days' => 2]],
    'position' => 252, // seconds into the current video
    'ebooks' => ['gds-command-handbook' => 34, 'visa-file-guide' => 1], // page reached
    'resources' => ['sales-tracker', 'sabre-sheet', 'visa-checklist'],
    'simulators' => ['sabre' => ['plan' => 'standard', 'left' => 62, 'total' => 100, 'in' => 6]],
    'orders' => [
        ['number' => 'TKA-10482', 'days' => 3, 'item' => 'sim:sabre:standard', 'status' => 'paid', 'method' => 'bKash'],
        ['number' => 'TKA-10477', 'days' => 4, 'item' => 'ebook:travel-english', 'status' => 'pending', 'method' => 'Nagad'],
        ['number' => 'TKA-10311', 'days' => 40, 'item' => 'bundle:yearly', 'status' => 'paid', 'method' => 'bKash'],
        ['number' => 'TKA-10290', 'days' => 46, 'item' => 'resource:group-deadlines', 'status' => 'refunded', 'method' => 'Card'],
        ['number' => 'TKA-10204', 'days' => 62, 'item' => 'course:sabre-master-class', 'status' => 'paid', 'method' => 'bKash'],
    ],
    'subscriptions' => [
        ['item' => 'sim:sabre:standard', 'in' => 6],
        ['item' => 'bundle:yearly', 'in' => 325],
        ['item' => 'sim:amadeus:starter', 'in' => -12],
    ],
    'affiliate' => [
        'code' => 'sample-01', 'clicks' => 184, 'sales' => 3, 'earned' => 2550, 'waiting' => 950,
        'recent' => [
            ['days' => 4, 'item' => 'course:amadeus-master-class', 'commission' => 950, 'status' => 'hold'],
            ['days' => 13, 'item' => 'course:visa-processing', 'commission' => 650, 'status' => 'confirmed'],
            ['days' => 21, 'item' => 'course:sabre-master-class', 'commission' => 950, 'status' => 'confirmed'],
        ],
        'payments' => [['days' => 7, 'amount' => 1600, 'method' => 'bKash'], ['days' => 38, 'amount' => 1250, 'method' => 'bKash']],
    ],
];
