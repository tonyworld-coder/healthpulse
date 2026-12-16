<article class="hp-card">
    <a class="hp-card-image-link" href="{{ route('blog.show', $article->slug) }}" tabindex="-1" aria-hidden="true">
    @if($article->cover_path)<img class="hp-card-image" src="{{ route('articles.cover', $article) }}" alt="" loading="lazy" width="640" height="400">
    @else<div class="hp-art hp-art-{{ ($article->id ?? 0) % 4 }}" aria-hidden="true"><span class="hp-art-orbit"></span><span class="hp-art-leaf hp-art-leaf-one"></span><span class="hp-art-leaf hp-art-leaf-two"></span><span class="hp-art-label">A moment for wellbeing</span></div>@endif
    </a>
    <div class="hp-card-body"><div class="hp-card-meta"><a class="hp-pill" href="{{ route('blog.index', ['category' => $article->category?->slug]) }}">{{ $article->category?->name ?? 'Wellbeing' }}</a><span>{{ $article->reading_minutes }} min read</span></div>
    <h3><a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a></h3><p>{{ $article->excerpt }}</p>
    <div class="hp-card-bottom"><span>{{ $article->author?->name ?? 'HealthPulse Editorial' }} · Health Writer <span aria-hidden="true">·</span> @if($article->published_at)<time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('M j, Y') }}</time>@else Educational read @endif</span><a href="{{ route('blog.show', $article->slug) }}" aria-label="Read {{ $article->title }}">↗</a></div></div>
</article>