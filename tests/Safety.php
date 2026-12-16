<?php

namespace Tests;

final class Safety
{
    public static function assertEnvironment(array $values): void
    {
        foreach (['APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'DB_URL' => ''] as $key => $expected) {
            if (($values[$key] ?? null) !== $expected) {
                throw new \RuntimeException('Tests refused: '.$key.' must use the isolated PHPUnit setting. No database work was started.');
            }
        }
    }

    public static function assertConfig(array $database): void
    {
        $sqlite = $database['connections']['sqlite'] ?? [];
        if (($database['default'] ?? null) !== 'sqlite' || ($sqlite['driver'] ?? null) !== 'sqlite' || ($sqlite['database'] ?? null) !== ':memory:' || !empty($sqlite['url']) || isset($sqlite['read']) || isset($sqlite['write'])) {
            throw new \RuntimeException('Tests refused: the resolved database must be SQLite :memory: without URL/read/write overrides.');
        }
    }
}
