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
    @php($singular = $kind === 'categories' ? 'category' : 'tag')
    <div class="mb-7"><h1 class="text-3xl font-bold text-slate-900">{{ ucfirst($kind) }}</h1><p class="mt-2 text-slate-600">Organize stories so readers can find the topics that matter to them.</p></div>
    @role('Admin')
    <form action="{{ route('admin.taxonomies.store', ['kind' => $kind]) }}" method="POST" class="mb-7 space-y-5 rounded-2xl border border-teal-100 bg-teal-50 p-6">
        @csrf
        <input type="hidden" name="_form" value="create">
        <h2 class="text-lg font-bold text-slate-900">Create {{ $singular }}</h2>
        <div class="grid gap-5 sm:grid-cols-2"><div><label for="new-name" class="text-sm font-semibold text-slate-700">Name *</label><input id="new-name" name="name" type="text" maxlength="80" required value="{{ old('_form') === 'create' ? old('name') : '' }}" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600"></div><div><label for="new-slug" class="text-sm font-semibold text-slate-700">Slug</label><input id="new-slug" type="text" readonly value="Generated from name" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 bg-slate-100" aria-describedby="slug-help"><p id="slug-help" class="mt-1 text-xs text-slate-500">A unique URL slug is generated automatically when saved.</p></div></div>
        @if($kind === 'categories')<div><label for="new-description" class="text-sm font-semibold text-slate-700">Description</label><textarea id="new-description" name="description" maxlength="500" rows="2" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('_form') === 'create' ? old('description') : '' }}</textarea></div>@endif
        <button type="submit" class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Create {{ $singular }}</button>
    </form>
    @else
    <p class="mb-6 rounded-xl bg-slate-100 px-5 py-4 text-sm text-slate-600">You can use these topics in articles. Only administrators can create, edit, or delete them.</p>
    @endrole
    <div class="space-y-4">
        @forelse($items as $item)
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @role('Admin')
            <form action="{{ route('admin.taxonomies.update', ['kind' => $kind, 'id' => $item->id]) }}" method="POST" class="space-y-4">
                @csrf @method('PATCH')
                <input type="hidden" name="_form" value="{{ $item->id }}">
                <div class="grid gap-5 sm:grid-cols-2"><div><label for="name-{{ $item->id }}" class="text-sm font-semibold text-slate-700">Name *</label><input id="name-{{ $item->id }}" name="name" type="text" maxlength="80" required value="{{ (string) old('_form') === (string) $item->id ? old('name') : $item->name }}" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600"></div><div><label for="slug-{{ $item->id }}" class="text-sm font-semibold text-slate-700">Slug (automatic)</label><input id="slug-{{ $item->id }}" type="text" readonly value="{{ $item->slug }}" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 bg-slate-50"><p class="mt-1 text-xs text-slate-500">Changing the name regenerates the slug.</p></div></div>
                @if($kind === 'categories')<div><label for="description-{{ $item->id }}" class="text-sm font-semibold text-slate-700">Description</label><textarea id="description-{{ $item->id }}" name="description" rows="2" maxlength="500" class="mt-2 w-full rounded-lg border-slate-300 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ (string) old('_form') === (string) $item->id ? old('description') : $item->description }}</textarea></div>@endif
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Save {{ $singular }}</button>
            </form>
            <form action="{{ route('admin.taxonomies.destroy', ['kind' => $kind, 'id' => $item->id]) }}" method="POST" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm('Delete this topic permanently?');">@csrf @method('DELETE')<button type="submit" class="text-sm font-semibold text-red-700 hover:underline">Delete {{ $singular }}</button>@if($kind === 'categories')<span class="ml-2 text-xs text-slate-500">Categories containing articles cannot be deleted.</span>@endif</form>
            @else
            <h2 class="text-lg font-bold text-slate-900">{{ $item->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $item->slug }}</p>@if($kind === 'categories' && $item->description)<p class="mt-3 whitespace-pre-line break-words text-slate-600">{{ $item->description }}</p>@endif
            @endrole
        </article>
        @empty
        <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center text-slate-500">No {{ $kind }} yet.</div>
        @endforelse
    </div>
</section>
@endsection
