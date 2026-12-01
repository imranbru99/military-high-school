@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cadethigh offers Cadet Admissions Tour, Military Pathways, Drill & Leadership Block, Honor & JROTC Desk, Service Academy Counseling, and Transcript & Service Log across West Point, Newburgh, Poughkeepsie, White Plains & Hudson Valley.</p>
        <div class="grid-3">
            @foreach([
                ['cadet-admissions-tour','Cadet Admissions Tour','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['military-pathways','Military Pathways','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['drill-leadership-block','Drill & Leadership Block','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['honor-jrotc-desk','Honor & JROTC Desk','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['service-academy-counseling','Service Academy Counseling','https://images.unsplash.com/photo-1579093763862-4a40a7082247?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-service-log','Transcript & Service Log','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
