<?php

declare(strict_types=1);

/*
 * Router script for the PHP built-in web server (development only):
 *   php -S 127.0.0.1:8000 demo/public/router.php
 *
 * It serves existing static files (e.g. installed bundle assets under
 * /bundles/) directly and forwards every other request to the front controller.
 */

if (\PHP_SAPI === 'cli-server') {
    $file = __DIR__.parse_url($_SERVER['REQUEST_URI'], \PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require __DIR__.'/index.php';
