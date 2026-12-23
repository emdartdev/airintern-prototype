<?php

/*
| Course structure. Titles and summaries are in lang/{locale}/courses.php.
| PLACEHOLDERS: weeks and lessons are sample values.
| code     three letters, used like an airport code
| format   recorded | live | mixed
| live_in  days from today to the next live class. meeting_url: Zoom or Google Meet. Never print it on a public page.
*/

return [
    'air-ticketing-visa-specialization' => [
        'code' => 'ATV', 'category' => 'track', 'level' => 'beginner', 'format' => 'mixed', 'live_in' => 3, 'live_time' => '20:00', 'meeting_url' => 'https://meet.google.com/xxx-xxxx-xxx', 'weeks' => 24, 'lessons' => 96,
        'stops' => ['air-ticketing-specialization', 'sabre-master-class', 'visa-processing', 'travel-accounting'],
    ],
    'sabre-master-class' => [
        'code' => 'SBR', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'live', 'live_in' => 2, 'live_time' => '20:00', 'meeting_url' => 'https://zoom.us/j/0000000000', 'weeks' => 8, 'lessons' => 24,
        'related' => ['air-ticketing-specialization', 'amadeus-master-class', 'gds-mastery-pro'],
    ],
    'amadeus-master-class' => ['code' => 'AMD', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'live', 'live_in' => 2, 'live_time' => '20:00', 'meeting_url' => 'https://zoom.us/j/0000000000', 'weeks' => 8, 'lessons' => 24, 'related' => ['air-ticketing-specialization', 'sabre-master-class', 'gds-mastery-pro']],
    'galileo-master-class' => ['code' => 'GAL', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'live', 'live_in' => 2, 'live_time' => '20:00', 'meeting_url' => 'https://zoom.us/j/0000000000', 'weeks' => 8, 'lessons' => 24, 'related' => ['air-ticketing-specialization', 'gds-mastery-pro', 'sabre-master-class']],
    'gds-mastery-pro' => ['code' => 'GDS', 'category' => 'aviation', 'level' => 'intermediate', 'format' => 'mixed', 'live_in' => 3, 'live_time' => '20:00', 'meeting_url' => 'https://meet.google.com/xxx-xxxx-xxx', 'weeks' => 10, 'lessons' => 40, 'related' => ['sabre-master-class', 'amadeus-master-class', 'galileo-master-class']],
    'air-ticketing-specialization' => ['code' => 'TKT', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'mixed', 'live_in' => 3, 'live_time' => '20:00', 'meeting_url' => 'https://meet.google.com/xxx-xxxx-xxx', 'weeks' => 10, 'lessons' => 36, 'related' => ['sabre-master-class', 'visa-processing', 'travel-accounting']],
    'visa-processing' => ['code' => 'VSA', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 6, 'lessons' => 20, 'related' => ['air-ticketing-specialization', 'office-workspace', 'travel-accounting']],
    'travel-accounting' => ['code' => 'ACC', 'category' => 'aviation', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 5, 'lessons' => 16, 'related' => ['office-workspace', 'air-ticketing-specialization']],
    'website-management' => ['code' => 'WEB', 'category' => 'it', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 6, 'lessons' => 18, 'related' => ['digital-marketing-ai', 'graphic-design-canva-ai']],
    'graphic-design-canva-ai' => ['code' => 'DSN', 'category' => 'it', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 5, 'lessons' => 16, 'related' => ['digital-marketing-ai', 'ai-literacy']],
    'ai-literacy' => ['code' => 'AIL', 'taught' => 'en', 'category' => 'it', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 4, 'lessons' => 12, 'related' => ['office-workspace', 'digital-marketing-ai']],
    'digital-marketing-ai' => ['code' => 'MKT', 'category' => 'it', 'level' => 'beginner', 'format' => 'mixed', 'live_in' => 3, 'live_time' => '20:00', 'meeting_url' => 'https://meet.google.com/xxx-xxxx-xxx', 'weeks' => 8, 'lessons' => 28, 'related' => ['graphic-design-canva-ai', 'website-management']],
    'office-workspace' => ['code' => 'OFC', 'category' => 'it', 'level' => 'beginner', 'format' => 'recorded', 'weeks' => 6, 'lessons' => 22, 'related' => ['travel-accounting', 'ai-literacy']],
];
