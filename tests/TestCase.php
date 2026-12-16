<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        require_once __DIR__.'/Safety.php';
        $values = [];
        foreach (['APP_ENV', 'DB_CONNECTION', 'DB_DATABASE', 'DB_URL'] as $key) {
            $values[$key] = getenv($key) === false ? null : getenv($key);
        }
        Safety::assertEnvironment($values);
        foreach ($values as $key => $value) {
            $_ENV[$key] = $_SERVER[$key] = $value;
        }
        $cache = getenv('APP_CONFIG_CACHE') ?: dirname(__DIR__).'/bootstrap/cache/config.php';
        if (is_file($cache)) {
            throw new \RuntimeException('Tests refused: cached application configuration exists.');
        }
        $app = parent::createApplication();
        Safety::assertConfig($app['config']->get('database'));
        // No secondary live connections are available to feature tests.
        $app['config']->set('database.connections', ['sqlite' => $app['config']->get('database.connections.sqlite')]);
        return $app;
    }
}
