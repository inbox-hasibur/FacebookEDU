<?php
/**
 * Database Configuration Template (MySQL / MariaDB for InfinityFree)
 *
 * Instructions:
 * 1. Copy this file to config/db.php (git-ignored so credentials never leak).
 * 2. Fill in your InfinityFree VistaPanel MySQL credentials (or local MySQL).
 * 3. In Sprint 2, schema.sql will be imported via phpMyAdmin and connected via PDO.
 */

return [
    'host'     => getenv('DB_HOST') ?: 'sqlXXX.infinityfree.com',
    'port'     => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'if0_XXXXXXXX_facebookedu',
    'username' => getenv('DB_USER') ?: 'if0_XXXXXXXX',
    'password' => getenv('DB_PASS') ?: 'your_vpanel_mysql_password',
    'charset'  => 'utf8mb4',
];
