<?php

/*
| Full page content for the Sabre Master Class. A lesson is [title, preview?].
| Commands live in the "command" key so they always stay left-to-right.
*/

return [
    'headline' => 'Learn to book and price flights in Sabre',
    'outcome' => ['Search flights and read an availability display', 'Build a complete booking with names, contacts and time limit', 'Price a booking and explain the fare to a customer', 'Issue, void and change a ticket in the correct order', 'Find and fix common booking errors'],
    'audience' => 'You want to work at a reservation or ticketing desk, or you already sell tickets and want to use Sabre with confidence. You do not need travel experience.',
    'not_for' => 'You already use Sabre every day. GDS Mastery Pro covers reissues, refunds and group bookings in depth.',
    'jobs' => ['Reservation Agent', 'Ticketing Officer', 'Travel Consultant'],
    'command' => ['title' => 'A command from lesson 5', 'body' => 'One line asks Sabre for flights from Dhaka to Dubai on 15 January.'],
    'modules' => [
        ['title' => 'How airline booking works', 'lessons' => [['What a GDS does', true], ['City, airport and airline codes', true], ['Signing in and the work area', false], ['Reading times, dates and classes', false]], 'assignment' => 'Decode 20 airport and airline codes'],
        ['title' => 'Searching for flights', 'lessons' => [['Availability by date and route', false], ['Direct and connecting flights', false], ['Schedules and flight details', false], ['Choosing the right booking class', false]], 'assignment' => null],
        ['title' => 'Building a booking', 'lessons' => [['Selling seats', false], ['Passenger names, children and infants', false], ['Contacts, time limit and received from', false], ['Saving and opening a booking', false]], 'assignment' => 'Create a booking for a family of four'],
        ['title' => 'Fares and pricing', 'lessons' => [['Reading a fare display', false], ['Pricing a booking', false], ['Taxes and baggage', false], ['Fare rules in simple words', false]], 'assignment' => 'Price one trip in three ways'],
        ['title' => 'Issuing tickets', 'lessons' => [['Before you issue: the checklist', false], ['Issuing an e-ticket', false], ['Voiding a ticket on the same day', false], ['Sending the itinerary to the customer', false]], 'assignment' => null],
        ['title' => 'Changes and real desk work', 'lessons' => [['Changing dates and cancelling', false], ['Special requests: meals, seats, wheelchair', false], ['Common errors and how to fix them', false], ['A full customer case from call to ticket', false]], 'assignment' => 'Handle a full customer case'],
    ],
    'requirements' => ['A computer for practice. You can watch lessons on a phone.', 'Basic English reading, because commands and airline messages are in English.', 'About five hours a week for classes and practice.'],
    'reviews' => [
        ['text' => '[Sample review] The instructor explains why each command works, so I stopped memorising them.', 'name' => 'Sample student 1'],
        ['text' => '[Sample review] The family booking assignment was hard, but the feedback was clear.', 'name' => 'Sample student 2'],
    ],
    'faq' => [
        ['Do I get access to the real Sabre system?', 'No. You practise with exercises and, when it launches, the Sabre simulator. The real system is only given to agencies by Sabre.'],
        ['What if I miss a live class?', 'The recording appears in your course after the class. Watching it counts towards your certificate.'],
        ['Will this course get me a job?', 'We cannot promise a job. The course teaches the skills that reservation and ticketing desks ask for, and gives you a certificate that employers can check.'],
        ['Is this an official Sabre certificate?', 'No. The certificate is from Air Intern Academy, an independent training provider.'],
    ],
];
