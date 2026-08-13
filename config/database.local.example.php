<?php
declare(strict_types=1);
/*
 * Optional localhost-only override.
 * Copy this file to database.local.php, then change the values only when your
 * XAMPP MySQL account is not root with a blank password.
 */
return [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'silverworks_login',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
