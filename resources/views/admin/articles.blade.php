@extends('health.layout')
@section('content')
<section class="hp-admin mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
<nav aria-label="Editorial navigation" class="mb-8 flex flex-wrap gap-2 border-b border-slate-200 pb-5 text-sm font-semibold">
    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Overview</a>
    <a href="{{ route('admin.articles.index') }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Articles</a>
    <a href="{{ route('admin.taxonomies.index', ['kind' => 'categories']) }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Categories</a>
    <a href="{{ route('admin.taxonomies.index', ['kind' => 'tags']) }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Tags</a>
    <a href="{{ route('admin.comments.index') }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Comments</a>
    @role('Admin')
    <a href="{{ route('admin.subscribers') }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Subscribers</a>
    <a href="{{ route('admin.contacts') }}" class="rounded-lg px-4 py-2 text-slate-700 hover:bg-teal-50 hover:text-teal-800">Contact messages</a>
    @endrole
</nav>
    <div class="mb-7 flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-3xl font-bold text-slate-900">Articles</h1><p class="mt-2 text-slate-600">Draft, review, and publish your health coverage.</p></div>@hasanyrole('Admin|Editor')<a href="{{ route('admin.articles.create') }}" class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">Create article</a>@endhasanyrole</div>
    <p class="hp-small hp-muted">On a small screen, scroll the table sideways to see every action.</p><div tabindex="0" role="region" aria-label="Articles table, scroll horizontally for actions" class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm"><table class="w-full text-left text-sm"><caption class="sr-only">All articles and editorial actions</caption><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th scope="col" class="px-6 py-4">Article</th><th scope="col" class="px-6 py-4">Category</th><th scope="col" class="px-6 py-4">Status</th><th scope="col" class="px-6 py-4">Publish date</th><th scope="col" class="px-6 py-4">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
    @forelse ($articles as $article)
        <tr><th scope="row" class="min-w-[240px] px-6 py-5 font-semibold text-slate-900">{{ $article->title }}@if($article->featured)<span class="mt-2 block text-xs font-medium text-teal-700">Featured</span>@endif</th><td class="px-6 py-5 text-slate-600">{{ $article->category?->name ?? 'Uncategorized' }}</td><td class="px-6 py-5"><span class="hp-status {{ $article->status === 'published' ? 'hp-status-published' : 'hp-status-draft' }}"><span aria-hidden="true">{{ $article->status === 'published' ? '✓' : '✎' }}</span>{{ ucfirst($article->status) }}</span>@if($article->status === 'published' && $article->published_at?->isFuture())<span class="mt-2 block text-xs text-amber-700">Scheduled</span>@endif</td><td class="whitespace-nowrap px-6 py-5 text-slate-600">{{ $article->published_at?->format('M j, Y H:i') ?? 'Not published' }}</td><td class="px-6 py-5">@hasanyrole('Admin|Editor')<div class="flex items-center gap-4"><a href="{{ route('admin.articles.edit', ['article' => $article->id]) }}" class="font-semibold text-teal-700 hover:underline" aria-label="Edit {{ $article->title }}">Edit</a><form action="{{ route('admin.articles.destroy', ['article' => $article->id]) }}" method="POST" onsubmit="return confirm('Delete this article permanently? This cannot be undone.');">@csrf @method('DELETE')<button type="submit" class="font-semibold text-red-700 hover:underline" aria-label="Delete {{ $article->title }}">Delete</button></form></div>@endhasanyrole</td></tr>
    @empty
        <tr><td colspan="5" class="px-6 py-12 text-center text-slate-500">No articles yet. Your drafts and published stories will appear here.</td></tr>
    @endforelse
    </tbody></table></div><div class="mt-6">{{ $articles->links() }}</div>
</section>
@endsection
