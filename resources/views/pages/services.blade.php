@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fluentbridge offers ESL Admissions Intake, Academic English Tracks, Pronunciation Studio Labs, Placement & Testing Desk, Student Services & Registrar, and Continuing ESL Pathways pathways across Boston, Cambridge, Brookline, Somerville & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['esl-admissions-intake','ESL Admissions Intake','https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80'],
                ['academic-english-tracks','Academic English Tracks','https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80'],
                ['pronunciation-studio-labs','Pronunciation Studio Labs','https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80'],
                ['placement-testing-desk','Placement & Testing Desk','https://images.unsplash.com/photo-1523580821562-f42f705e392e?auto=format&fit=crop&w=1600&q=80'],
                ['student-services-registrar','Student Services & Registrar','https://images.unsplash.com/photo-1516321498254-5e30c1c0b68e?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-esl-pathways','Continuing ESL Pathways','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
