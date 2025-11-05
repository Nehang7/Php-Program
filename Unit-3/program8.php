<?php
// Set env variable in terminal or XAMPP config: putenv("APP_ENV=development");

$env = $_ENV['APP_ENV'] ?? 'production';

if ($env === 'development') {
    echo "Using Development DB Config";
} else {
    echo "Using Production DB Config";
}
