@extends('layouts.app')

@section('title', 'Growthline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Growthline</h1>
        <p>Growthline stores a metric name, the week, the number, and the note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Growth</a>
        </div>
        <ul><li><strong>Metric</strong> — stored on each Growth Metrics record.</li><li><strong>Week</strong> — stored on each Growth Metrics record.</li><li><strong>Number</strong> — stored on each Growth Metrics record.</li><li><strong>Note</strong> — stored on each Growth Metrics record.</li></ul>
    </div>
</section>
@endsection
