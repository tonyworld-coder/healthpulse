<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
class Article extends Model {
 use HasFactory, HasSlug;
 protected $fillable=['title','excerpt','body','cover_path','category_id','author_id','status','featured','published_at','meta_title','meta_description','disclaimer'];
 protected function casts():array{return ['featured'=>'boolean','published_at'=>'datetime'];}
 public function getSlugOptions():SlugOptions{return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug')->doNotGenerateSlugsOnUpdate();}
 public function scopePublished($query){return $query->where('status','published')->whereNotNull('published_at')->where('published_at','<=',now());}
 public function category(){return $this->belongsTo(Category::class);} public function author(){return $this->belongsTo(User::class,'author_id');} public function tags(){return $this->belongsToMany(Tag::class);} public function comments(){return $this->hasMany(Comment::class);} public function getReadingMinutesAttribute(){return max(1,(int)ceil(str_word_count($this->body)/200));}
}
