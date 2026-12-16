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
    @role('Admin')
    <div class="mb-7"><p class="text-xs font-bold uppercase tracking-widest text-teal-700">Administrator access</p><h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $title === 'Contacts' ? 'Contact messages' : $title }}</h1><p class="mt-2 text-slate-600">{{ $title === 'Subscribers' ? 'Readers who have opted in to the HealthPulse newsletter.' : 'Messages sent through the HealthPulse contact form.' }}</p><p class="mt-2 text-sm text-slate-500">{{ number_format($records->total()) }} {{ $records->total() === 1 ? 'record' : 'records' }} &middot; Read-only view. Handle personal information with care.</p></div>
    @if($title === 'Subscribers')
    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm"><table class="w-full text-left text-sm"><caption class="sr-only">Newsletter subscribers</caption><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th scope="col" class="px-6 py-4">Email address</th><th scope="col" class="px-6 py-4">Consent recorded</th><th scope="col" class="px-6 py-4">Subscribed</th></tr></thead><tbody class="divide-y divide-slate-100">
    @forelse($records as $record)<tr><th scope="row" class="break-all px-6 py-5 font-medium text-slate-900">{{ $record->email }}</th><td class="whitespace-nowrap px-6 py-5 text-slate-600">{{ $record->consented_at ?? 'Not recorded' }}</td><td class="whitespace-nowrap px-6 py-5 text-slate-600">{{ $record->created_at?->format('M j, Y H:i') }}</td></tr>@empty<tr><td colspan="3" class="px-6 py-12 text-center text-slate-500">No subscribers yet.</td></tr>@endforelse
    </tbody></table></div>
    @else
    <div class="space-y-5">
        @forelse($records as $record)
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><div class="flex flex-wrap items-start justify-between gap-3"><div><h2 class="break-words text-lg font-bold text-slate-900">{{ $record->subject ?: 'No subject' }}</h2><p class="mt-2 break-words text-sm font-semibold text-slate-700">{{ $record->name }}</p><p class="mt-1 break-all text-sm text-slate-500">{{ $record->email }}</p></div><p class="text-xs text-slate-500">{{ $record->created_at?->format('M j, Y H:i') }}</p></div><div class="mt-5 whitespace-pre-wrap break-words border-t border-slate-100 pt-5 leading-relaxed text-slate-700">{{ $record->message }}</div></article>
        @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center text-slate-500">No contact messages yet.</div>
        @endforelse
    </div>
    @endif
    <div class="mt-6">{{ $records->links() }}</div>
    @else
    <h1 class="text-2xl font-bold text-slate-900">Administrator access required</h1><p class="mt-3 text-slate-600">Only administrators can view subscriber and contact information.</p>
    @endrole
</section>
@endsection
