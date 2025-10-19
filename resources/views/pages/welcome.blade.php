@extends("../layout/master")

@section("title","Welcome Page")
@section("content")

<div class="container">
    <h1>This is Welcome Page</h1>
    <h2>Name: {{ $trainee_name }}</h2>
    <h2>Id : {{ $trainee_id }}</h2>
    <h2>Round : {{ $trainee_round }}</h2>
</div>
@endsection