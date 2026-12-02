@extends('layouts.app')

@section('title', 'Packlist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Packlist</h1>
        <p>Packlist is an item for a named trip, packed or not, and the bag it goes in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Pack</a>
        </div>
        <ul><li><strong>Trip</strong> — stored on each Packing List record.</li><li><strong>Item</strong> — stored on each Packing List record.</li><li><strong>Bag</strong> — stored on each Packing List record.</li><li><strong>Packed</strong> — stored on each Packing List record.</li></ul>
    </div>
</section>
@endsection
