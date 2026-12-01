@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Witsridge offers Campus Skills Diagnostic, Quantitative Methods Coaching, Literature Survey Block, Braamfontein Lab Studio, Graduate Research Cohort, and Faculty Progress Review across Johannesburg, Sandton, Pretoria, Soweto & Gauteng Metro.</p>
        <div class="grid-3">
            @foreach([
                ['campus-skills-diagnostic','Campus Skills Diagnostic','https://images.unsplash.com/photo-1484313111201-164be2a2a851?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['literature-survey-block','Literature Survey Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['braamfontein-lab-studio','Braamfontein Lab Studio','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research-cohort','Graduate Research Cohort','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
