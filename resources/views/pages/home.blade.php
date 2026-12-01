@extends('layouts.app')

@section('title', 'Fluentbridge English Center')
@section('meta_description', 'Fluentbridge connects esl admissions intake, academic english tracks, pronunciation studio labs, placement & testing desk, student services & registrar, and continuing esl pathways on one ERP — so placement scores, cohort hours, and coach notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fluentbridge<br>English Language Center</h1>
        <p>Fluentbridge connects esl admissions intake, academic english tracks, pronunciation studio labs, placement & testing desk, student services & registrar, and continuing esl pathways on one ERP — so placement scores, cohort hours, and coach notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a english language center consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore english language center programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fluentbridge offers ESL Admissions Intake, Academic English Tracks, Pronunciation Studio Labs, Placement & Testing Desk, Student Services & Registrar, and Continuing ESL Pathways pathways across Boston, Cambridge, Brookline, Somerville & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['esl-admissions-intake','ESL Admissions Intake','Checklists committees can audit.','https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80'],
                ['academic-english-tracks','Academic English Tracks','Program maps advisers share.','https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80'],
                ['pronunciation-studio-labs','Pronunciation Studio Labs','Pronunciation Studio Labs linked to one timeline.','https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Somerville learners choose Fluentbridge</h2>
        <p class="lede">A english language center that treats admissions, program tracks, practice labs, registrar desks, and lifelong learning as one learner record — not six disconnected inboxes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the learner portal before coach review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to level audits</h3>
                <p>Coaches and registrars share the same level map used for clearance and invoicing.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready learner services</h3>
                <p>Testing, practice labs, and registrar desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fluentbridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,240</strong> Active learners</div>
                    <div class="metric"><strong>$2.4M</strong> Enrollment pipeline</div>
                    <div class="metric"><strong>96</strong> Intakes in review</div>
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
