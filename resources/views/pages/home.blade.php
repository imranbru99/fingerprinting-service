@extends('layouts.app')

@section('title', 'Inkmark Identity')
@section('meta_description', 'Phoenix fingerprinting for licensing and employment — Live Scan, ink cards, and submission receipts on one appointment job so nothing gets lost between the scanner and the agency.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Inkmark<br>Identity</h1>
        <p>Phoenix fingerprinting for licensing and employment — Live Scan, ink cards, and submission receipts on one appointment job so nothing gets lost between the scanner and the agency.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a fingerprint appointment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fingerprint services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkmark Identity provides Live Scan appointments, ink FD-258 cards, mobile onsite fingerprinting, licensing packet reviews, rejection reprints, and employer bulk booking desks across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['live-scan-appointment','Live Scan Appointment','Electronic capture with routing notes.','https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=1600&q=80'],
                ['ink-card-fd258','Ink Card (FD-258)','Quality-checked hard-copy cards.','https://images.unsplash.com/photo-1633265486064-086b219458ec?auto=format&fit=crop&w=1600&q=80'],
                ['mobile-onsite','Mobile Onsite','Employer and school fingerprint days.','https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why East Valley clients choose Inkmark</h2>
        <p class="lede">A fingerprint desk that treats ORI codes, card quality, and submission receipts as tracked work — not a walk-in free-for-all.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Appointment-first flow</h3>
                <p>Slots reserve scanner time so licensing deadlines hold.</p>
            </div>
            <div class="panel">
                <h3>Card quality checks</h3>
                <p>Ink and Live Scan rejects get logged before resubmission.</p>
            </div>
            <div class="panel">
                <h3>ERP submission notes</h3>
                <p>Receipts and invoices sit on the same client visit.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Inkmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Appts this week</div>
                    <div class="metric"><strong>$38k</strong> Month revenue</div>
                    <div class="metric"><strong>16</strong> Cards pending</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
