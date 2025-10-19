@extends("./../layouts/master");
@section("title", "About Us!");
@section("styles");
<style>
    body {
        background-color: lightgray;
    }
</style>


@endsection;
@section("content")

@php

    $name ="Rahat";
    $name ="Rayhan";


@endphp

<x-alert type="info">
    This is an important alert—check it out!
    <h1 class="text-danger">This is a test page</h1>
    <p>My name is <?php //echo $name; ?></p>
    <p>My name is {{$name}}</p>
</x-alert>
    @for ($i = 1; $i < 15; $i++)
        <li>The number is {{$i}}</li>
    @endfor
    @if(true)
        <h1>true</h1>
    @endif
    @switch("Rahat")
        @case("Rahat")
            <h1>This is Rahat</h1>
        @break

        @case("Rayhan")
            <h1>This is Boss</h1>
        @break

        @default
            <h1>No match found</h1>
    
    @endswitch
@endsection