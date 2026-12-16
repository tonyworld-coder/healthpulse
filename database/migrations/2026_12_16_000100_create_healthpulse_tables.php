<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up():void {
 Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->string('slug')->unique();$t->text('description')->nullable();$t->timestamps();});
 Schema::create('tags',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->string('slug')->unique();$t->timestamps();});
 Schema::create('articles',function(Blueprint $t){$t->id();$t->string('title');$t->string('slug')->unique();$t->text('excerpt');$t->longText('body');$t->string('cover_path')->nullable();$t->foreignId('category_id')->constrained()->restrictOnDelete();$t->foreignId('author_id')->constrained('users')->restrictOnDelete();$t->string('status')->default('draft')->index();$t->boolean('featured')->default(false);$t->timestamp('published_at')->nullable()->index();$t->string('meta_title')->nullable();$t->text('meta_description')->nullable();$t->text('disclaimer')->nullable();$t->timestamps();});
 Schema::create('article_tag',function(Blueprint $t){$t->foreignId('article_id')->constrained()->cascadeOnDelete();$t->foreignId('tag_id')->constrained()->cascadeOnDelete();$t->primary(['article_id','tag_id']);});
 Schema::create('comments',function(Blueprint $t){$t->id();$t->foreignId('article_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->text('body');$t->boolean('approved')->default(false);$t->timestamps();});
 Schema::create('bookmarks',function(Blueprint $t){$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('article_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->primary(['user_id','article_id']);});
 Schema::create('subscribers',function(Blueprint $t){$t->id();$t->string('email')->unique();$t->timestamp('consented_at');$t->timestamps();});
 Schema::create('contacts',function(Blueprint $t){$t->id();$t->string('name');$t->string('email');$t->string('subject');$t->text('message');$t->timestamps();});
}
public function down():void{foreach(['contacts','subscribers','bookmarks','comments','article_tag','articles','tags','categories'] as $table)Schema::dropIfExists($table);}
};
