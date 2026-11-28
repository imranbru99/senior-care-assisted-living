@extends('layouts.app')

@section('title', 'Oakmere Senior Living')
@section('meta_description', 'Assisted living and memory support in Madison — calm daily routines, transparent family updates, and care operations tracked from tour to residency.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakmere<br>Senior Living</h1>
        <p>Assisted living and memory support in Madison — calm daily routines, transparent family updates, and care operations tracked from tour to residency.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a community tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View care services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakmere provides community tours, assisted living residencies, memory-support suites, respite stays, care-level assessments, and family care conferences across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['community-tour','Community Tour','Walkthrough with clear care-level next steps.','https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?auto=format&fit=crop&w=1600&q=80'],
                ['assisted-living','Assisted Living','Suites with ADL support and familiar routines.','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
                ['memory-support','Memory Support','Secure neighborhood with structured engagement.','https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Dane County families choose Oakmere</h2>
        <p class="lede">Care teams who treat routines, meds coordination, and family communication as one system — not sticky notes on a fridge.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Dignity in routine</h3>
                <p>Morning and evening rhythms designed with residents — not around staff convenience alone.</p>
            </div>
            <div class="panel">
                <h3>Family-visible updates</h3>
                <p>Tour notes, care levels, and billing live where families can ask clear questions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run community</h3>
                <p>Admissions, supplies, and appointments stay on one operations record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakmere ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open inquiries</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>46</strong> Supply lots</div>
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
