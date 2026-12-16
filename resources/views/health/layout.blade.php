<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ request()->routeIs('blog.show') && isset($article) ? ($article->meta_description ?: $article->excerpt) : 'HealthPulse — approachable articles and practical ideas for everyday wellbeing. Educational demo, not medical advice.' }}">
    <meta name="theme-color" content="#087f75">
    <title>{{ request()->routeIs('blog.show') && isset($article) ? ($article->meta_title ?: $article->title) : trim($__env->yieldContent('title', 'Everyday wellbeing, thoughtfully explored')) }} · HealthPulse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite('resources/css/refresh.css')
</head>
<body class="hp-body" id="page-top">
<a class="hp-skip" href="#main-content">Skip to content</a>
<div class="hp-topbar">A little knowledge. A healthier perspective. <span>Educational demo · Not medical advice</span></div>
<header class="hp-header"><div class="hp-container hp-nav">
    <a class="hp-brand" href="{{ route('home') }}" aria-label="HealthPulse home"><span class="hp-brand-mark" aria-hidden="true">✚</span>Health<span>Pulse</span></a>
    <button type="button" class="hp-menu-toggle" aria-expanded="false" aria-controls="main-nav">Menu <span aria-hidden="true">☰</span></button>
    <nav id="main-nav" class="hp-nav-links" aria-label="Main navigation">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
        <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Explore articles</a>
        <a href="{{ route('bmi') }}" @if(request()->routeIs('bmi')) aria-current="page" @endif>BMI calculator</a>
        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
        <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        <div class="hp-nav-account">@auth
            <a class="hp-button hp-button-small hp-button-outline" href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="hp-text-button" type="submit">Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a><a class="hp-button hp-button-small" href="{{ route('register') }}">Join HealthPulse <span aria-hidden="true">↗</span></a>
        @endauth</div>
    </nav>
</div><form class="hp-container hp-top-search" role="search" action="{{ route('blog.index') }}" method="GET"><label class="sr-only" for="top-search">Search health tips</label><span aria-hidden="true">⌕</span><input id="top-search" type="search" name="q" maxlength="120" value="{{ request('q') }}" placeholder="Search health tips..."><button type="submit" class="hp-button">Search <span aria-hidden="true">→</span></button></form></header>
<main id="main-content" tabindex="-1">
@if(session('success'))<div class="hp-container"><div class="hp-alert hp-alert-success" role="status">{{ session('success') }}</div></div>@endif
@if(session('status') && is_string(session('status')))<div class="hp-container"><div class="hp-alert" role="status">{{ session('status') }}</div></div>@endif
@if($errors->any())<div class="hp-container"><div class="hp-alert hp-alert-error" role="alert"><strong>Almost there — please check these details.</strong>@if(request()->routeIs('admin.articles.*'))<p>Your article has not been saved yet. Your text is still in the form; please reselect any upload.</p>@else<p>Please fix the details below and try again.</p>@endif<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
@yield('content')
</main>
<footer class="hp-footer"><div class="hp-container"><div class="hp-footer-grid">
    <div><a class="hp-brand" href="{{ route('home') }}"><span class="hp-brand-mark" aria-hidden="true">✚</span>Health<span>Pulse</span></a><p>Small steps. Curious minds.<br>A thoughtful space for everyday wellbeing.</p><span class="hp-eyebrow">YOUR EVERYDAY WELLNESS READ</span></div>
    <div><h2>Explore</h2><a href="{{ route('blog.index') }}">All articles</a><a href="{{ route('bmi') }}">BMI calculator</a><a href="{{ route('about') }}">Our approach</a></div>
    <div><h2>Stay connected</h2><a href="{{ route('contact') }}">Contact us</a>@guest<a href="{{ route('register') }}">Create an account</a><a href="{{ route('login') }}">Member login</a>@else<a href="{{ route('dashboard') }}">Your dashboard</a>@endguest</div>
    <div class="hp-footer-note"><h2>A note on your health</h2><p>HealthPulse is an educational demo. Content is not clinically reviewed and is not a substitute for professional medical advice, diagnosis, or treatment. Speak to a qualified healthcare professional about your circumstances.</p></div>
</div><div class="hp-footer-bottom"><span>© {{ date('Y') }} HealthPulse. Built for learning.</span><span>Stay curious. Be kind to yourself.</span></div></div></footer>
<script>
document.querySelector('.hp-menu-toggle')?.addEventListener('click', function () {
    const expanded = this.getAttribute('aria-expanded') === 'true';
    this.setAttribute('aria-expanded', String(!expanded));
    document.getElementById('main-nav').classList.toggle('is-open', !expanded);
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const toggle = document.querySelector('.hp-menu-toggle');
    if (toggle?.getAttribute('aria-expanded') === 'true') {
        toggle.setAttribute('aria-expanded', 'false');
        document.getElementById('main-nav').classList.remove('is-open');
        toggle.focus();
    }
});
</script>
@stack('scripts')
</body>
</html>