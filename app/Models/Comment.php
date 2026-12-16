<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model { protected $fillable=['article_id','user_id','body','approved']; protected function casts():array{return ['approved'=>'boolean'];} public function article(){return $this->belongsTo(Article::class);} public function user(){return $this->belongsTo(User::class);} }
