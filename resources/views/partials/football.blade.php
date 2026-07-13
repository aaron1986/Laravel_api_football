@extends('layouts.app')

@section('content')

<h1>{{ $team['name'] }} Fixtures</h1>

<img src="{{ $team['logo'] }}" width="100">

@foreach ($fixtures as $fixture)

<div class="card mb-3 p-3">

    <img src="{{ $fixture['competition_logo'] }}" width="30">

    <strong>{{ $fixture['competition'] }}</strong>

    <br><br>

    <img src="{{ $fixture['home_logo'] }}" width="35">
    {{ $fixture['home'] }}

    <strong>
        {{ $fixture['home_score'] }} - {{ $fixture['away_score'] }}
    </strong>

    {{ $fixture['away'] }}
    <img src="{{ $fixture['away_logo'] }}" width="35">

    <br>

    {{ $fixture['status'] }}

    <br>

    {{ $fixture['time'] }}

</div>

@endforeach
