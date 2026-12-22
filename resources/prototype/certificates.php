<?php

/* Sample certificates for the verify page. Status: valid | revoked. */

return [
    'AIA-7K2M-94QX' => ['status' => 'valid', 'name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'course' => 'sabre-master-class', 'completed' => '2026-11-30', 'issued' => '2026-12-03'],
    'AIA-3TPW-8HLC' => ['status' => 'valid', 'name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'course' => 'visa-processing', 'completed' => '2026-09-14', 'issued' => '2026-09-16'],
    'AIA-9RVK-22DN' => ['status' => 'revoked', 'name' => t4('Sample student 2', 'নমুনা শিক্ষার্থী ২', 'طالب تجريبي 2', '示例学员 2'), 'course' => 'travel-accounting', 'completed' => '2026-06-10', 'issued' => '2026-06-12', 'revoked' => '2026-08-01'],
];
