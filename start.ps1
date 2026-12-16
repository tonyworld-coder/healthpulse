$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$php = Join-Path $PSScriptRoot '.tools/php/php.exe'
if (!(Test-Path $php)) { throw 'PHP 8.4.28 is required at .tools/php/php.exe. See README.md.' }
$version = & $php -r 'echo PHP_VERSION;'
if ($version -ne '8.4.28') { throw "This setup requires PHP 8.4.28; found $version. No global runtime was changed." }
if (!(Test-Path 'vendor/autoload.php')) { throw 'Run composer install first. See README.md.' }
if (!(Test-Path 'public/build/manifest.json')) { throw 'Run npm.cmd install and npm.cmd run build first.' }
Write-Host 'HealthPulse: http://127.0.0.1:8080 (Ctrl+C to stop this server). If occupied, keep the existing server; do not kill it.'
& ./.tools/php/php.exe -S 127.0.0.1:8080 -t public
exit $LASTEXITCODE
