<?php
namespace Tests\Unit;
use App\Support\ArticleBody;
use PHPUnit\Framework\TestCase;
class ArticleBodyTest extends TestCase {
 public function test_headings_have_unique_safe_ids_and_plain_text_is_preserved(): void {
  $blocks=ArticleBody::blocks("Intro

## Same heading
One

## Same heading
Two

### <script>alert(1)</script>");
  $headings=array_values(array_filter($blocks,fn($b)=>$b['type']==='heading'));
  $this->assertSame(['article-section-1','article-section-2','article-section-3'],array_column($headings,'id'));
  $this->assertSame('<script>alert(1)</script>',$headings[2]['text']);
  $this->assertSame('Intro',$blocks[0]['text']);
 }
}
