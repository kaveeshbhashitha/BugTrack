<?php
declare(strict_types=1);

define('APP_NAME', 'QA Test & Bug Manager');
define('BASE_URL', '/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
