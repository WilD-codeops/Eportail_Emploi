<?php

$databaseDefaults = [
    'host' => 'localhost',
    'dbname' => 'eportailemploi',
    'user' => 'root',
    'password' => '',
];

$dbPassword = getenv('DB_PASSWORD') ?: $databaseDefaults['password'];
$dbPasswordFile = getenv('DB_PASSWORD_FILE');

if ($dbPasswordFile !== false && $dbPasswordFile !== '') {
    if (!is_readable($dbPasswordFile)) {
        throw new RuntimeException('The database password file configured by DB_PASSWORD_FILE is not readable.');
    }

    $passwordFromFile = file_get_contents($dbPasswordFile);
    if ($passwordFromFile === false) {
        throw new RuntimeException('Unable to read the database password file configured by DB_PASSWORD_FILE.');
    }

    $dbPassword = trim($passwordFromFile);
}

return [
    'host' => getenv('DB_HOST') ?: $databaseDefaults['host'],
    'dbname' => getenv('DB_DATABASE') ?: $databaseDefaults['dbname'],
    'user' => getenv('DB_USERNAME') ?: $databaseDefaults['user'],
    'password' => $dbPassword,
    'charset' => 'utf8mb4',
];