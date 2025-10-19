@extends("../layout/master")
@section("title","Home Page")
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
  
    <h1 class="text-center ">This is My Home Page</h1>
    <h2 class="text-center">Hello Tanjila</h2>
    <x-alert type="success">
        Welcome to laravel Framework
    </x-alert>
    <div>
          <x-alert type="danger">
             This is another alert message.
         </x-alert>
    </div>
</div>
@endsection

