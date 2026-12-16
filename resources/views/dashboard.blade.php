@extends('health.layout')
@section('title','Your dashboard')
@section('content')
<section class="hp-section hp-container"><span class="hp-eyebrow">YOUR HEALTHPULSE</span><h1>Welcome, {{ auth()->user()->name }}</h1><p class="hp-muted">Make space for curiosity. Keep your favorite reads close.</p><div class="hp-member-cards">
<a class="hp-member-card" href="{{ route('bookmarks.index') }}"><span class="hp-stat-icon" aria-hidden="true">♡</span><h2>Saved articles</h2><p>Your personal reading corner.</p><span class="hp-link">Open your collection →</span></a>
<a class="hp-member-card" href="{{ route('profile.edit') }}"><span class="hp-stat-icon" aria-hidden="true">⚙</span><h2>Account settings</h2><p>Keep your profile and password up to date.</p><span class="hp-link">Manage your account →</span></a>
<a class="hp-member-card" href="{{ route('blog.index') }}"><span class="hp-stat-icon" aria-hidden="true">▤</span><h2>Find your next read</h2><p>Simple ideas for everyday wellbeing.</p><span class="hp-link">Explore health tips →</span></a>
@hasanyrole('Admin|Editor')<a class="hp-member-card" href="{{ route('admin.dashboard') }}"><span class="hp-stat-icon" aria-hidden="true">✎</span><h2>Editorial dashboard</h2><p>Manage articles and your community.</p><span class="hp-link">Open editorial tools →</span></a>@endhasanyrole
</div>@hasanyrole('Admin|Editor')<div class="hp-actions mt-8"><a class="hp-button" href="{{ route('admin.articles.create') }}">＋ Create article</a></div>@endhasanyrole</section>
@endsection
