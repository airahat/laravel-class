@extends("../layouts/master")
@section("title", "Welcome!")
 @section("content")
<div class="container">
  <h1>Welcome to Homepage</h1>
</div>
<x-alert >
    This is a warning alert—check it out!
</x-alert>


<h1>Name: {{ $boss }}</h1>
<h1>Round: {{ $round }}</h1>

  @endsection