@extends('health.layout')
@section('content')
<section class="hp-section hp-container"><div class="mx-auto max-w-md rounded-2xl border border-teal-100 bg-white p-8 shadow-sm"><h1 class="mb-6 text-2xl font-bold text-teal-900">Your HealthPulse account</h1>{{ $slot }}</div></section>
@endsection
