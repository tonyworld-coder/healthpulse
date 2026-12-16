<?php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$connection = $app['db']->connection();
if ($connection->getDriverName() !== 'sqlite') { fwrite(STDERR, 'Not SQLite; aborting verification backup.'.PHP_EOL); exit(1); }
$pdo = $connection->getPdo();
$database = $connection->getDatabaseName();
$mode = $argv[1] ?? 'inspect';
if ($mode === 'backup') {
    $backup = __DIR__.'/healthpulse-before-part-b-20261216-'.date('His').'.sqlite';
    $pdo->exec('VACUUM INTO '.$pdo->quote($backup));
    $check = new PDO('sqlite:'.$backup);
    if ($check->query('PRAGMA integrity_check')->fetchColumn() !== 'ok') { throw new RuntimeException('Backup integrity failed'); }
    echo 'BACKUP='.$backup.PHP_EOL;
}
$counts = [];
foreach ($pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name") as $row) {
    $name = $row['name'];
    $counts[$name] = (int)$pdo->query('SELECT COUNT(*) FROM "'.str_replace('"','""',$name).'"')->fetchColumn();
}
echo json_encode(['driver'=>'sqlite', 'database'=>$database, 'integrity'=>$pdo->query('PRAGMA integrity_check')->fetchColumn(), 'counts'=>$counts], JSON_PRETTY_PRINT).PHP_EOL;
