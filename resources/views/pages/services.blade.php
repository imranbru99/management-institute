@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Helmspan offers leadership admissions, management degree tracks, executive coaching blocks, corporate placement desk, housing & registrar, continuing management education pathways across Chicago, Evanston, Oak Park, Naperville & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['leadership-admissions','Leadership Admissions','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['management-degree-tracks','Management Degree Tracks','https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=80'],
                ['executive-coaching-blocks','Executive Coaching Blocks','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-placement-desk','Corporate Placement Desk','https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1600&q=80'],
                ['housing-registrar','Housing & Registrar','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-management','Continuing Management Education','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
