@extends('layouts.app')

@section('title', 'Meritspan Advisors')
@section('meta_description', 'Meritspan Advisors helps Austin students find scholarships, polish essays, and build award-ready applications.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Meritspan<br>Advisors</h1>
        <p>Scholarship search, essay coaching, and award strategy for Austin families — timelines that stay documented from first match to final submission.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a scholarship consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View advising services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meritspan provides scholarship matching, essay intensives, FAFSA/CSS guidance, interview prep, and award appeal strategy across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['scholarship-match-audit','Scholarship Match Audit','Fit-first lists with deadline calendars.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['essay-intensive','Essay Intensive','Outline-to-polish coaching with tracked drafts.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['interview-prep','Interview Prep','Mock panels for local and national awards.','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin families choose Meritspan</h2>
        <p class="lede">Award strategy that respects real deadlines — clear match lists, essay drafts, and follow-ups that actually happen.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Match lists that matter</h3>
                <p>We prioritize fit and likelihood, not endless generic databases.</p>
            </div>
            <div class="panel">
                <h3>Essay coaching with structure</h3>
                <p>Drafts move from outline to polished submission with tracked revisions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run advising cases</h3>
                <p>Consults, packets, and invoices sync so every student has one clean record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Meritspan ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Open cases</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>54</strong> Essay packets</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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