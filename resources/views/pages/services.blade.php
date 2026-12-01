@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sorbonnelane offers Humanities Skills Diagnostic, Quantitative Methods Coaching, Archive Source Review, Latin Quarter Lab Studio, Graduate Scholar Cohort, and Dean Progress Review across Paris, Boulogne, Saint-Denis, Versailles & Ile-de-France.</p>
        <div class="grid-3">
            @foreach([
                ['humanities-skills-diagnostic','Humanities Skills Diagnostic','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1502602898657-3e91765cbb20?auto=format&fit=crop&w=1600&q=80'],
                ['archive-source-review','Archive Source Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['latin-quarter-lab-studio','Latin Quarter Lab Studio','https://images.unsplash.com/photo-1475485279303-608987a6e1a9?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-scholar-cohort','Graduate Scholar Cohort','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
