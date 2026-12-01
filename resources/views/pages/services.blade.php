@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Harborcrimson offers Scholarly Skills Diagnostic, Analytic Methods Coaching, Seminar Review Block, Yard Lab Studio, Fellowship Scholar Cohort, and Dean Progress Review across Cambridge, Boston, Brookline, Somerville & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['scholarly-skills-diagnostic','Scholarly Skills Diagnostic','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['analytic-methods-coaching','Analytic Methods Coaching','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['seminar-review-block','Seminar Review Block','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['yard-lab-studio','Yard Lab Studio','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['fellowship-scholar-cohort','Fellowship Scholar Cohort','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
