<?php

/*
| Builds lang/{en,bn,ar,zh}/NAME.php from lang/source/NAME.txt, so the four
| languages always have the same keys. One line per text:
|   key.path | English | বাংলা | العربية | 中文
| Run: composer lang
*/

$locales = ['en', 'bn', 'ar', 'zh'];
foreach (glob(__DIR__.'/../lang/source/*.txt') as $file) {
    $name = basename($file, '.txt');
    $out = array_fill_keys($locales, []);
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $n => $line) {
        if (trim($line) === '' || $line[0] === '#') {
            continue;
        }
        $parts = array_map('trim', explode(' | ', $line));
        if (count($parts) !== 5) {
            fwrite(STDERR, "$name.txt line ".($n + 1).': expected 5 columns, found '.count($parts)."\n");
            exit(1);
        }
        foreach ($locales as $i => $locale) {
            $ref = &$out[$locale];
            foreach (explode('.', $parts[0]) as $key) {
                $ref = &$ref[$key];
            }
            $ref = $parts[$i + 1];
            unset($ref);
        }
    }
    foreach ($out as $locale => $data) {
        file_put_contents(__DIR__."/../lang/$locale/$name.php", "<?php\n\n// Generated from lang/source/$name.txt. Edit that file, then run: composer lang\n\nreturn ".var_export($data, true).";\n");
    }
    echo "$name: ".count(file($file))." lines\n";
}
