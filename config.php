<?php

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

define('DB_HOST', 'sql105.infinityfree.com');
define('DB_USER', 'if0_43749468');
define('DB_PASS', 'E6He4onb6cfok1');
define('DB_NAME', 'if0_43749468_library');

define('SMTP_EMAIL', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');

define('OTP_FALLBACK_DISPLAY', true);
