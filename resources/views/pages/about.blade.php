@extends("../layout/master")

@section("title","About Page")
   
@section('styles')
     <style>
        body {
            background-color: #bcdbce;
        }
        nav{
            background-color: #92aeb4;
        }

    </style>

@endsection


@section("content")

<div class="container">
    <h1>This is About Page</h1>
    <h2>Welcome to laravel Framework</h2>
     @for ($i = "1"; $i <= 10; $i++)
         <h1>{{ $i }}</h1>

    @endfor
</div>

@endsection
