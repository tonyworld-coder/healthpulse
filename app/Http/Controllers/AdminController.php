<?php
namespace App\Http\Controllers;
use App\Models\{Article,Category,Tag,Comment,Subscriber,Contact};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManager;
class AdminController extends Controller {
 public function dashboard(){return view('admin.dashboard',['totalViews'=>\App\Support\ArticleViews::total(),'counts'=>['Articles'=>Article::count(),'Categories'=>Category::count(),'Comments'=>Comment::count(),'Subscribers'=>Subscriber::count(),'Contacts'=>Contact::count()],'articles'=>Article::with('category')->latest()->take(5)->get()]);}
 public function articles(){return view('admin.articles',['articles'=>Article::with('category')->latest()->paginate(15)]);}
 public function create(){return $this->form(new Article(['status'=>'draft']));}
 public function edit(Article $article){return $this->form($article);}
 private function form(Article $article){return view('admin.article-form',['article'=>$article,'categories'=>Category::orderBy('name')->get(),'tags'=>Tag::orderBy('name')->get()]);}
 private function validated(Request $r):array{return $r->validate(['title'=>'required|string|max:180','excerpt'=>'required|string|max:500','body'=>'required|string|min:30|max:100000','category_id'=>'required|exists:categories,id','tags'=>'nullable|array','tags.*'=>'integer|exists:tags,id','status'=>['required',Rule::in(['draft','published'])],'featured'=>'nullable|boolean','published_at'=>'nullable|date','meta_title'=>'nullable|string|max:180','meta_description'=>'nullable|string|max:300','disclaimer'=>'nullable|string|max:1000','cover'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:max_width=6000,max_height=6000'],['title.required'=>'Please give your article a title.','excerpt.required'=>'Please add a short preview for readers.','body.required'=>'Please write the article before saving.','body.min'=>'Your article needs at least 30 characters. Add a little more detail and try again.','category_id.required'=>'Please choose a category for your article.','category_id.exists'=>'That category is no longer available. Please choose another.','cover.max'=>'Your image is a little too large. Please choose one under 4 MB.','cover.image'=>'Please choose a JPEG, PNG, or WebP image.']);}
 private function persist(Request $r,Article $article){$data=$this->validated($r);$tags=$data['tags']??[];unset($data['tags'],$data['cover']);$data['featured']=$r->boolean('featured');$data['published_at']=$data['status']==='published'?($data['published_at']??now()):null;$data['author_id']=$article->author_id??$r->user()->id;$old=$article->cover_path;if($r->hasFile('cover')){$path='covers/'.Str::uuid().'.webp';$image=ImageManager::gd()->read($r->file('cover')->getRealPath())->scaleDown(width:1600,height:1000)->toWebp(82);if(!Storage::disk('local')->put($path,(string)$image)){throw \Illuminate\Validation\ValidationException::withMessages(['cover'=>'The cover could not be stored. Your existing article and cover have not been changed.']);}$data['cover_path']=$path;}try{\Illuminate\Support\Facades\DB::transaction(function()use($article,$data,$tags){$article->fill($data)->save();$article->tags()->sync($tags);});}catch(\Throwable $e){if(isset($path))Storage::disk('local')->delete($path);throw $e;}if(isset($path)&&$old)Storage::disk('local')->delete($old);return redirect()->route('admin.articles.index')->with('success','Article saved!');}
 public function store(Request $r){return $this->persist($r,new Article);}
 public function update(Request $r,Article $article){return $this->persist($r,$article);}
 public function destroy(Article $article){$path=$article->cover_path;$article->delete();if($path)Storage::disk('local')->delete($path);return back()->with('success','Article deleted.');}
 private function taxonomy(string $kind):string{abort_unless(in_array($kind,['categories','tags']),404);return $kind==='categories'?Category::class:Tag::class;}
 public function taxonomies(string $kind){$model=$this->taxonomy($kind);return view('admin.taxonomies',['kind'=>$kind,'items'=>$model::orderBy('name')->get()]);}
 public function saveTaxonomy(Request $r,string $kind,?int $id=null){$model=$this->taxonomy($kind);$item=$id?$model::findOrFail($id):new $model;$data=$r->validate(['name'=>['required','string','max:80',Rule::unique($kind,'name')->ignore($item->id)],'description'=>'nullable|string|max:500']);$slug=Str::slug($data['name']);if($slug==='')$slug='topic';$base=$slug;$n=2;while($model::where('slug',$slug)->when($item->exists,fn($q)=>$q->whereKeyNot($item->id))->exists())$slug=$base.'-'.$n++;$data['slug']=$slug;if($kind==='tags')unset($data['description']);$item->fill($data)->save();return back()->with('success','Topic saved.');}
 public function deleteTaxonomy(string $kind,int $id){$model=$this->taxonomy($kind);$item=$model::findOrFail($id);if($kind==='categories'&&$item->articles()->exists())return back()->withErrors(['category'=>'Move or delete articles before deleting this category.']);$item->delete();return back()->with('success','Topic deleted.');}
 public function comments(){return view('admin.comments',['comments'=>Comment::with('article','user')->latest()->paginate(20)]);}
 public function approve(Comment $comment){$comment->update(['approved'=>true]);return back()->with('success','Comment approved.');}
 public function deleteComment(Comment $comment){$comment->delete();return back()->with('success','Comment deleted.');}
 public function subscribers(){return view('admin.records',['title'=>'Subscribers','records'=>Subscriber::latest()->paginate(20)]);}
 public function contacts(){return view('admin.records',['title'=>'Contacts','records'=>Contact::latest()->paginate(20)]);}
}
