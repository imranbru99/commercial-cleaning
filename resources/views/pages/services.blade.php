@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightspan cleans offices, medical suites, retail floors, and common areas with night janitorial, day porter, floor care, and post-construction cleans across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['night-janitorial','Night Janitorial','https://images.unsplash.com/photo-1497366811353-94c9e4c1e0c6?auto=format&fit=crop&w=1600&q=80'],
                ['day-porter','Day Porter','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80'],
                ['medical-suite-clean','Medical Suite Clean','https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80'],
                ['floor-care','Floor Care','https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80'],
                ['post-construction','Post-Construction','https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1600&q=80'],
                ['retail-floor-clean','Retail Floor Clean','https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'],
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
