@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sporehaven grows oyster, lion\'s mane, and shiitake programs with wholesale cases, market pounds, CSA add-ons, inoculations, and tours across the Pioneer Valley.</p>
        <div class="grid-3">
            @foreach([
                ['oyster-cycle','Oyster Production Cycle','https://images.unsplash.com/photo-1615485925612-833e2f6f18d2?auto=format&fit=crop&w=1600&q=80'],
                ['lions-mane-cycle','Lion\'s Mane Cycle','https://images.unsplash.com/photo-1606923829579-0cb981a83e2e?auto=format&fit=crop&w=1600&q=80'],
                ['shiitake-cycle','Shiitake Cycle','https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Case Order','https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?auto=format&fit=crop&w=1600&q=80'],
                ['market-stand','Market Stand Lot','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
                ['farm-tour','Farm Tour','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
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
