@extends('layouts.app')

@section('title', 'Millbench Woodworks')
@section('meta_description', 'Asheville custom woodworking where shop drawings, lumber grades, and install crews share one stack — not pencil marks on the outfeed table.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Millbench<br>Woodworks</h1>
        <p>Asheville custom woodworking where shop drawings, lumber grades, and install crews share one stack — not pencil marks on the outfeed table.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse woodworking services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Millbench builds custom cabinetry, furniture pieces, built-ins, doors & millwork, finish samples, and on-site install packages across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['custom-cabinetry','Custom Cabinetry','Hardware schedules on the ticket.','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['built-ins','Built-Ins','Field dims before first cut.','https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1600&q=80'],
                ['install-packages','Install Packages','Crew notes and punch lists.','https://images.unsplash.com/photo-1622147681246-984faef9c3b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Western NC clients choose Millbench</h2>
        <p class="lede">A downtown shop that treats species selection, joinery notes, and finish schedules as documented work — not hallway conversations.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Drawing-first builds</h3>
                <p>Cuts start only after shop drawings are approved.</p>
            </div>
            <div class="panel">
                <h3>Lumber grades logged</h3>
                <p>Species and grade stay tied to each job ticket.</p>
            </div>
            <div class="panel">
                <h3>ERP-run benches</h3>
                <p>Inventory, invoices, and install dates sit next to the build board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Millbench ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Open builds</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>5</strong> In finish</div>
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
