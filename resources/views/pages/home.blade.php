@extends('layouts.app')

@section('title', 'Franchise')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Franchise</h1>
        <p>Franchise tracks a unit, the owner, the fee, and the last audit date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Franchise</a>
        </div>
        <ul><li><strong>Unit</strong> — stored on each Franchise Tools record.</li><li><strong>Owner</strong> — stored on each Franchise Tools record.</li><li><strong>Fee</strong> — stored on each Franchise Tools record.</li><li><strong>Last audit</strong> — stored on each Franchise Tools record.</li></ul>
    </div>
</section>
@endsection
