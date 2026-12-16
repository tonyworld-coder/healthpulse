<?php

require dirname(__DIR__).'/vendor/autoload.php';
require_once __DIR__.'/Safety.php';

// Fail closed before Laravel boots or RefreshDatabase can run.
$values = [];
foreach (['APP_ENV', 'DB_CONNECTION', 'DB_DATABASE', 'DB_URL'] as $key) {
    $values[$key] = getenv($key) === false ? null : getenv($key);
}
\Tests\Safety::assertEnvironment($values);
foreach ($values as $key => $value) {
    $_ENV[$key] = $_SERVER[$key] = $value;
}
$cache = getenv('APP_CONFIG_CACHE') ?: dirname(__DIR__).'/bootstrap/cache/config.php';
if (is_file($cache)) {
    throw new RuntimeException('Tests refused: cached application configuration exists. Clear it before testing.');
}
