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
    <div class="mb-7"><h1 class="text-3xl font-bold text-slate-900">Comment moderation</h1><p class="mt-2 text-slate-600">Keep the conversation helpful, respectful, and safe. Approve comments before they appear publicly.</p></div>
    <div class="space-y-5">
        @forelse($comments as $comment)
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4"><div><h2 class="font-bold text-slate-900">{{ $comment->user?->name ?? 'Deleted user' }}</h2><p class="mt-1 text-sm text-slate-500">{{ $comment->created_at?->format('M j, Y H:i') }}</p></div><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $comment->approved ? 'bg-teal-50 text-teal-800' : 'bg-amber-50 text-amber-800' }}">{{ $comment->approved ? 'Approved' : 'Awaiting review' }}</span></div>
            <p class="mt-4 text-sm text-slate-500">On: @if($comment->article)<a href="{{ route('admin.articles.edit', ['article' => $comment->article->id]) }}" class="font-semibold text-teal-700 hover:underline">{{ $comment->article->title }}</a>@else<span>Deleted article</span>@endif</p>
            <p class="mt-4 whitespace-pre-wrap break-words leading-relaxed text-slate-700">{{ $comment->body }}</p>
            @hasanyrole('Admin|Editor')
            <div class="mt-5 flex flex-wrap items-center gap-4 border-t border-slate-100 pt-4">
                @unless($comment->approved)<form method="POST" action="{{ route('admin.comments.approve', ['comment' => $comment->id]) }}">@csrf @method('PATCH')<button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Approve comment</button></form>@endunless
                <form method="POST" action="{{ route('admin.comments.destroy', ['comment' => $comment->id]) }}" onsubmit="return confirm('Delete this comment permanently?');">@csrf @method('DELETE')<button type="submit" class="text-sm font-semibold text-red-700 hover:underline">Delete comment</button></form>
            </div>
            @endhasanyrole
        </article>
        @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center"><h2 class="font-semibold text-slate-900">No comments to review</h2><p class="mt-2 text-sm text-slate-500">Reader comments will appear here.</p></div>
        @endforelse
    </div>
    <div class="mt-6">{{ $comments->links() }}</div>
</section>
@endsection
