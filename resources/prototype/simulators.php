<?php

/*
| One everyday task, typed in each system: flights from Dhaka (DAC) to
| Dubai (DXB) on 15 January. Each part maps to lang home.simulators.parts.
*/

return [
    'sabre' => ['name' => 'Sabre', 'code' => 'SBR', 'parts' => ['availability' => '1', 'date' => '15JAN', 'from' => 'DAC', 'to' => 'DXB']],
    'amadeus' => ['name' => 'Amadeus', 'code' => 'AMD', 'parts' => ['availability' => 'AN', 'date' => '15JAN', 'from' => 'DAC', 'to' => 'DXB']],
    'galileo' => ['name' => 'Galileo', 'code' => 'GAL', 'parts' => ['availability' => 'A', 'date' => '15JAN', 'from' => 'DAC', 'to' => 'DXB']],
];
