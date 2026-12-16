<?php
namespace Tests\Feature;
use App\Models\{Article,Category,User};
use App\Support\ArticleViews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Schema};
use Tests\TestCase;
class UiUpgradeTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp();$this->withoutVite();}
 private function article(array $extra=[]): Article {
  return Article::create(array_merge(['title'=>'A friendly health story','excerpt'=>'A short introduction.','body'=>"## Read safely\nPlain text here.\n\n## Read safely\n<script>alert(1)</script>",'category_id'=>Category::firstOrCreate(['slug'=>'wellbeing'],['name'=>'Wellbeing'])->id,'author_id'=>User::factory()->create()->id,'status'=>'published','published_at'=>now()->subDay()],$extra));
 }
 public function test_page_has_safe_unique_headings_progress_and_toc(): void {
  $a=$this->article();$this->get('/blog/'.$a->slug)->assertOk()->assertSee('id="article-section-1"',false)->assertSee('id="article-section-2"',false)->assertSee('Table of contents')->assertSee('reading-progress')->assertSee('&lt;script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);
 }
 public function test_views_are_real_aggregate_requests_and_weekly_only(): void {
  $a=$this->article();$old=$this->article(['title'=>'Old popular story']);$draft=$this->article(['title'=>'Private draft','status'=>'draft']);
  DB::table('article_daily_views')->insert(['article_id'=>$old->id,'view_date'=>now()->startOfWeek()->subDay()->toDateString(),'views'=>99]);
  DB::table('article_daily_views')->insert(['article_id'=>$draft->id,'view_date'=>now()->toDateString(),'views'=>500]);
  $this->get('/blog/'.$a->slug)->assertOk();$this->get('/blog/'.$a->slug)->assertOk();$this->head('/blog/'.$a->slug)->assertOk();
  $this->assertDatabaseHas('article_daily_views',['article_id'=>$a->id,'views'=>2]);
  $this->assertSame([$a->id],ArticleViews::trending()->modelKeys());
  $this->get('/')->assertSee('2 recorded views this week')->assertSee('Trending this week');
 }
 public function test_missing_optional_analytics_table_does_not_break_public_pages(): void {
  $a=$this->article();Schema::drop('article_daily_views');
  $this->get('/')->assertOk()->assertSee('View tracking is not enabled yet');
  $this->get('/blog/'.$a->slug)->assertOk();$this->assertNull(ArticleViews::total());
 }
 public function test_home_and_bmi_expose_accessible_controls(): void {
  $this->get('/')->assertOk()->assertSee('Search health tips...')->assertSee('HEALTH TIP OF THE DAY')->assertSee('aria-controls="main-nav"',false);
  $this->get('/bmi')->assertOk()->assertSee('bmi-gauge')->assertSee('not a diagnosis')->assertSee('not a linear scale');
 }
}
