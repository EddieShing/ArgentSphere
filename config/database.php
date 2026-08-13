<?php
declare(strict_types=1);
/*
 * ArgentSphere database profiles.
 *
 * LOCALHOST / XAMPP
 * -----------------
 * ArgentSphere automatically uses the "local" profile when opened through
 * localhost, 127.0.0.1, ::1, a .test host, or a .local host.
 * Default XAMPP database: silverworks_login / root / blank password.
 * To override without touching this file, copy database.local.example.php to
 * database.local.php and edit that private file.
 *
 * LIVE / GODADDY
 * --------------
 * ArgentSphere automatically uses the "production" profile on a real domain.
 * Replace the three placeholders below before opening the live website.
 */
return [
    'local' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'silverworks_login',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],

    'production' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'CPANELPREFIX_argentsphere',
        'username' => 'CPANELPREFIX_argentuser',
        'password' => 'CHANGE_ME_USE_A_LONG_RANDOM_PASSWORD',
        'charset' => 'utf8mb4',
    ],
];
