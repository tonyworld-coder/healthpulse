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
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-widest text-teal-700">HealthPulse editorial</p><h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Dashboard</h1><p class="mt-2 text-slate-600">Manage trustworthy health stories and your community.</p></div>
        @hasanyrole('Admin|Editor')<a href="{{ route('admin.articles.create') }}" class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">Create article</a>@endhasanyrole
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($counts as $label => $count)
            @if (!in_array($label, ['Subscribers', 'Contacts']) || auth()->user()->hasRole('Admin'))
                @php($countRoute = match($label) { 'Articles' => route('admin.articles.index'), 'Categories' => route('admin.taxonomies.index', ['kind' => 'categories']), 'Comments' => route('admin.comments.index'), 'Subscribers' => route('admin.subscribers'), 'Contacts' => route('admin.contacts'), default => route('admin.dashboard') })
                <a href="{{ $countRoute }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-teal-500"><span class="hp-stat-icon" aria-hidden="true">{{ match($label) { 'Articles' => '▤', 'Categories' => '▦', 'Comments' => '☏', 'Subscribers' => '♡', default => '✉' } }}</span><span class="text-sm font-medium text-slate-500">{{ $label }}</span><span class="mt-3 block text-4xl font-bold text-slate-900">{{ number_format($count) }}</span><span class="mt-4 block text-sm font-semibold text-teal-700">View {{ strtolower($label) }} &rarr;</span></a>
            @endif
        @endforeach
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><span class="hp-stat-icon" aria-hidden="true">↗</span><span class="text-sm font-medium text-slate-500">Total article views</span><strong class="mt-3 block text-4xl text-slate-900">{{ $totalViews === null ? 'Not enabled' : number_format($totalViews) }}</strong><p class="mt-4 text-sm text-slate-600">{{ $totalViews === null ? 'Enable the additive view-tracking migration to begin. No historical data is available.' : 'Recorded page requests since tracking began, including repeat visits. Not unique readers; deleted articles are excluded.' }}</p></div>
    </div>
    <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between gap-3"><h2 class="text-xl font-bold text-slate-900">Recent articles</h2><a href="{{ route('admin.articles.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">View all</a></div>
        <ul class="divide-y divide-slate-100">
            @forelse ($articles as $article)
                <li class="flex flex-wrap items-center justify-between gap-3 py-4"><div class="min-w-0"><a href="{{ route('admin.articles.edit', ['article' => $article->id]) }}" class="break-words font-semibold text-slate-900 hover:text-teal-700">{{ $article->title }}</a><p class="mt-1 text-sm text-slate-500">{{ $article->category?->name ?? 'Uncategorized' }} &middot; {{ $article->created_at?->format('M j, Y') }}</p></div><span class="hp-status {{ $article->status === 'published' ? 'hp-status-published' : 'hp-status-draft' }}"><span aria-hidden="true">{{ $article->status === 'published' ? '✓' : '✎' }}</span>{{ ucfirst($article->status) }}</span></li>
            @empty
                <li class="py-8 text-slate-500">No articles yet. Create your first health story to get started.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
