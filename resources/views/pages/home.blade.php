@extends('layouts.app')

@section('title', 'Moneyfriday')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Moneyfriday</h1>
        <p>Moneyfriday is a Friday note: what surprised you, what to cut, and the week total.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Friday</a>
        </div>
        <ul><li><strong>Week of</strong> — stored on each Weekly Money Review record.</li><li><strong>Surprised by</strong> — stored on each Weekly Money Review record.</li><li><strong>Cut next</strong> — stored on each Weekly Money Review record.</li><li><strong>Week total</strong> — stored on each Weekly Money Review record.</li></ul>
    </div>
</section>
@endsection
