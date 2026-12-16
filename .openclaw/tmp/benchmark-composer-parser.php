<?php
require 'phar://C:/laragon/bin/composer/composer.phar/vendor/autoload.php';
chdir(dirname(__DIR__,2));
$files=[];foreach(['app','vendor/fakerphp/faker/src'] as $dir){foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir,FilesystemIterator::SKIP_DOTS))as$f){if($f->getExtension()==='php')$files[]=$f->getPathname();if(count($files)>=100)break 2;}}
$start=microtime(true);foreach($files as$f)file_get_contents($f);echo 'READ_100='.round(microtime(true)-$start,4).PHP_EOL;
$start=microtime(true);foreach($files as$f)php_strip_whitespace($f);echo 'STRIP_100='.round(microtime(true)-$start,4).PHP_EOL;
$start=microtime(true);foreach($files as$f)Composer\ClassMapGenerator\PhpFileParser::findClasses($f);echo 'PARSE_100='.round(microtime(true)-$start,4).PHP_EOL;
$start=microtime(true);$c=Composer\ClassMapGenerator\PhpFileParser::findClasses('vendor/fakerphp/faker/src/Faker/ORM/Propel2/ColumnTypeGuesser.php');echo 'LAST_FILE_SECONDS='.round(microtime(true)-$start,4).PHP_EOL;
