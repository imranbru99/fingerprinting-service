@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkmark Identity provides Live Scan appointments, ink FD-258 cards, mobile onsite fingerprinting, licensing packet reviews, rejection reprints, and employer bulk booking desks across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['live-scan-appointment','Live Scan Appointment','https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=1600&q=80'],
                ['ink-card-fd258','Ink Card (FD-258)','https://images.unsplash.com/photo-1633265486064-086b219458ec?auto=format&fit=crop&w=1600&q=80'],
                ['mobile-onsite','Mobile Onsite Fingerprinting','https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1600&q=80'],
                ['licensing-packet-review','Licensing Packet Review','https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1600&q=80'],
                ['rejection-reprint','Rejection Reprint','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['employer-bulk-desk','Employer Bulk Desk','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1600&q=80'],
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
