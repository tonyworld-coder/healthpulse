<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class ArticleViews
{
    public static function available(): bool
    {
        return Schema::hasTable('article_daily_views');
    }

    public static function record(Article $article): void
    {
        if (!self::available() || request()->method() !== 'GET') return;
        // Aggregate page requests only: no visitor IDs, cookies, or IP addresses.
        DB::table('article_daily_views')->insertOrIgnore(['article_id' => $article->id, 'view_date' => now()->toDateString(), 'views' => 0]);
        DB::table('article_daily_views')->where('article_id', $article->id)->where('view_date', now()->toDateString())->increment('views');
    }

    public static function total(): ?int
    {
        return self::available() ? (int) DB::table('article_daily_views')->sum('views') : null;
    }

    public static function trending()
    {
        if (!self::available()) return collect();
        return Article::published()->with('category', 'author')
            ->join('article_daily_views', 'articles.id', '=', 'article_daily_views.article_id')
            ->where('view_date', '>=', now()->startOfWeek()->toDateString())
            ->where('view_date', '<=', now()->toDateString())
            ->select('articles.*')->selectRaw('SUM(article_daily_views.views) as weekly_views')
            ->groupBy(array_map(fn ($column) => 'articles.'.$column, Schema::getColumnListing('articles')))
            ->havingRaw('SUM(article_daily_views.views) > 0')->orderByDesc('weekly_views')->orderByDesc('articles.id')->take(3)->get();
    }
}
