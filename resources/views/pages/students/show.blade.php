@extends('layout.master')
@section('title','Student Details Page')   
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
    <h1>This is Student Details Page</h1>   
    <h2>Student Name : {{ $student['name'] }}</h2>
    <h2>Student ID: {{ $student['id'] }}</h2>
    <h2>Student Round : {{ $student['round'] }}</h2>

</div>
@endsection