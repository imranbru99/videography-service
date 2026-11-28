@extends('layouts.app')

@section('title', 'Reelforge Media')
@section('meta_description', 'Atlanta videography for brand films, corporate stories, and event coverage — storyboards, shoot days, and edit rounds tracked so stakeholders see cuts, not mystery folders.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Reelforge<br>Media</h1>
        <p>Atlanta videography for brand films, corporate stories, and event coverage — storyboards, shoot days, and edit rounds tracked so stakeholders see cuts, not mystery folders.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a production quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore video services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Reelforge Media delivers brand films, corporate videos, event coverage, documentary shorts, social cutdowns, and edit retainers across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['brand-film','Brand Film','Storyboards locked before call time.','https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-video','Corporate Video','Interviews with B-roll manifests.','https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1600&q=80'],
                ['event-coverage','Event Coverage','Multi-cam with published load-in.','https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Atlanta shoots with Reelforge</h2>
        <p class="lede">A crew that treats shot lists, audio kits, and delivery dates as one production — so approvals match what lands in the cut.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Storyboard-first briefs</h3>
                <p>Shot lists and audio notes are locked before call time.</p>
            </div>
            <div class="panel">
                <h3>Edit-round visibility</h3>
                <p>Rough cuts, notes, and finals sit on the same project card.</p>
            </div>
            <div class="panel">
                <h3>ERP-run productions</h3>
                <p>Crew, gear, and invoices share one timeline from scout to delivery.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Reelforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Active productions</div>
                    <div class="metric"><strong>$218k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Camera kits</div>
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
