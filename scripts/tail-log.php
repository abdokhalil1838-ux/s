<?php

$path = __DIR__.'/../storage/logs/laravel.log';

if (! file_exists($path)) {
    touch($path);
}

$handle = fopen($path, 'r');

if ($handle === false) {
    fwrite(STDERR, "Unable to open log file: {$path}".PHP_EOL);
    exit(1);
}

fseek($handle, 0, SEEK_END);

while (true) {
    clearstatcache(true, $path);

    $size = filesize($path);
    $position = ftell($handle);

    if ($size !== false && $size > $position) {
        echo fread($handle, $size - $position);
    }

    usleep(250000);
}
