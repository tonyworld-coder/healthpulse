<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use Tests\Safety;
class TestIsolationTest extends TestCase {
 public function test_live_environment_is_rejected_before_database_access(): void {
  $this->expectException(\RuntimeException::class);
  Safety::assertEnvironment(['APP_ENV'=>'testing','DB_CONNECTION'=>'sqlite','DB_DATABASE'=>'database/database.sqlite','DB_URL'=>'']);
 }
 public function test_url_override_is_rejected(): void {
  $this->expectException(\RuntimeException::class);
  Safety::assertConfig(['default'=>'sqlite','connections'=>['sqlite'=>['driver'=>'sqlite','database'=>':memory:','url'=>'sqlite:///live.sqlite']]]);
 }
 public function test_memory_configuration_is_accepted(): void {
  Safety::assertConfig(['default'=>'sqlite','connections'=>['sqlite'=>['driver'=>'sqlite','database'=>':memory:','url'=>'']]]);
  $this->assertTrue(true);
 }
}
