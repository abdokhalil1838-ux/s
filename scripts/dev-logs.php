<?php

if (extension_loaded('pcntl')) {
    passthru('php artisan pail --timeout=0', $exitCode);
} else {
    passthru('php scripts/tail-log.php', $exitCode);
}

exit($exitCode);
