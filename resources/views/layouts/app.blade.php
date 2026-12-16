@extends('health.layout')
@section('content')
<section class="hp-section hp-container">@isset($header)<div class="mb-8">{{ $header }}</div>@endisset{{ $slot }}</section>
@endsection
