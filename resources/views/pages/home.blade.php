@extends('layouts.app')

@section('title', 'Sporehaven Farms')
@section('meta_description', 'Pioneer Valley mushrooms grown on scheduled fruiting cycles — oyster, lion\'s mane, and shiitake for chefs, markets, and CSA add-ons with ERP-tracked blocks.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sporehaven<br>Farms</h1>
        <p>Pioneer Valley mushrooms grown on scheduled fruiting cycles — oyster, lion\'s mane, and shiitake for chefs, markets, and CSA add-ons with ERP-tracked blocks.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request wholesale pricing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View farm programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sporehaven grows oyster, lion\'s mane, and shiitake programs with wholesale cases, market pounds, CSA add-ons, inoculations, and tours across the Pioneer Valley.</p>
        <div class="grid-3">
            @foreach([
                ['oyster-cycle','Oyster Production Cycle','Scheduled oyster flushes for kitchens and markets.','https://images.unsplash.com/photo-1615485925612-833e2f6f18d2?auto=format&fit=crop&w=1600&q=80'],
                ['lions-mane-cycle','Lion\'s Mane Cycle','Specialty crowns with grade notes for plating.','https://images.unsplash.com/photo-1606923829579-0cb981a83e2e?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Case Order','Case packs with lot codes and pickup windows.','https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why chefs book Sporehaven</h2>
        <p class="lede">Predictable fruiting windows, honest grade notes, and pickup days that match prep — not surprise flushes that miss the menu.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cycle-aware harvests</h3>
                <p>We schedule fruiting rooms so standing orders land when kitchens need them.</p>
            </div>
            <div class="panel">
                <h3>Block-lot tracking</h3>
                <p>Substrate lots, spawn dates, and grades live on the same job as invoices.</p>
            </div>
            <div class="panel">
                <h3>Market + wholesale sync</h3>
                <p>Farm-stand pounds and restaurant cases pull from one inventory count.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sporehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>96</strong> Active blocks</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Wholesale accounts</div>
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
