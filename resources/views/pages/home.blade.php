@extends('layouts.app')

@section('title', 'Brightspan Commercial Clean')
@section('meta_description', 'Atlanta night and day commercial cleaning with zone checklists, supply tracking, and ERP-run routes — so facility managers get measurable nights, not vague assurances.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightspan<br>Commercial Clean</h1>
        <p>Atlanta night and day commercial cleaning with zone checklists, supply tracking, and ERP-run routes — so facility managers get measurable nights, not vague assurances.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a site walk</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cleaning services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightspan cleans offices, medical suites, retail floors, and common areas with night janitorial, day porter, floor care, and post-construction cleans across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['night-janitorial','Night Janitorial','Checklist-driven after-hours cleans.','https://images.unsplash.com/photo-1497366811353-94c9e4c1e0c6?auto=format&fit=crop&w=1600&q=80'],
                ['day-porter','Day Porter','Daytime lobby and restroom coverage.','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80'],
                ['floor-care','Floor Care','Scheduled wax, burnish, and carpet.','https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Atlanta facilities pick Brightspan</h2>
        <p class="lede">Janitorial teams who treat checklists and supply restocks as operational products — not optional extras.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Zone checklists</h3>
                <p>Restrooms, kitchens, and floors audited against the contract scope.</p>
            </div>
            <div class="panel">
                <h3>Supply visibility</h3>
                <p>Paper, soap, and chemicals tracked so stockouts are rare.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Sites, crews, invoices, and appointments on one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Active sites</div>
                    <div class="metric"><strong>$312k</strong> Pipeline</div>
                    <div class="metric"><strong>120</strong> Crew shifts</div>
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
