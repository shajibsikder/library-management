<?php

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

define('DB_HOST', 'LOCALHOST');
define('DB_USER', 'DB_USERNAME');
define('DB_PASS', 'DB_PASSWORD');
define('DB_NAME', 'DB_NAME');

define('SMTP_EMAIL', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');

define('OTP_FALLBACK_DISPLAY', true);
