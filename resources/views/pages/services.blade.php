@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Millbench builds custom cabinetry, furniture pieces, built-ins, doors & millwork, finish samples, and on-site install packages across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['custom-cabinetry','Custom Cabinetry','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['furniture-pieces','Furniture Pieces','https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1600&q=80'],
                ['built-ins','Built-Ins','https://images.unsplash.com/photo-1622147681246-984faef9c3b2?auto=format&fit=crop&w=1600&q=80'],
                ['doors-millwork','Doors & Millwork','https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1600&q=80'],
                ['finish-samples','Finish Samples','https://images.unsplash.com/photo-1631679706909-1844bb25bf34?auto=format&fit=crop&w=1600&q=80'],
                ['install-packages','Install Packages','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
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
