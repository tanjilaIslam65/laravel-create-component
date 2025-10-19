{{-- ata students foilder er manage page --}}
@extends('layout.master')
@section('title','Student Page')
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
@section('content')
<div class="container">
    <h1>Student Page</h1>
    <div class="row g-3">
         @foreach ( $students as $item)
            <div class="col">
                <a href="/student/{{ $item['id'] }}" class="text-derection-none">
                    <div class="card">
                            <div class="card-body">
                                <span class="badge bg-dark">{{ $item['id'] }}</span>
                                <h5 class="card-title">{{ $item['name'] }}</h5>
                            </div>
                    </div>      


                </a>
                      
                
            </div>
           
         @endforeach

    </div>
   

</div>
@endsection