<?php
$base='phar://C:/laragon/bin/composer/composer.phar/';
foreach (['vendor/composer/class-map-generator/src/PhpFileCleaner.php','vendor/composer/class-map-generator/src/PhpFileParser.php','src/Composer/Command/DumpAutoloadCommand.php'] as $file) { echo "FILE: $file\n"; $lines=file($base.$file); foreach ($lines as $i=>$line) { if ($file !== 'src/Composer/Command/DumpAutoloadCommand.php' || preg_match('/optimize|Option|config->get/',$line)) echo ($i+1).':'.$line; }}
