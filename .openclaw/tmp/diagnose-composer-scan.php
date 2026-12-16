<?php
require 'phar://C:/laragon/bin/composer/composer.phar/vendor/autoload.php';
$root=dirname(__DIR__,2); chdir($root);
$last=''; $start=microtime(true); $count=0;
register_shutdown_function(function()use(&$last,&$count,$start){echo 'LAST_FILE='.$last.' COUNT='.$count.' SECONDS='.round(microtime(true)-$start,3).PHP_EOL;});
foreach (['app','database','tests','vendor'] as $dir) { foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir,FilesystemIterator::SKIP_DOTS)) as $file) { if ($file->getExtension()!=='php') continue; $last=$file->getPathname(); Composer\ClassMapGenerator\PhpFileParser::findClasses($last); $count++; if($count%500===0)echo $count.' files '.round(microtime(true)-$start,2).' sec'.PHP_EOL; } }
