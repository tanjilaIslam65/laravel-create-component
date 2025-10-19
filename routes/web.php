<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $name = 'Tanjila';
    $id= 1288531;
    $round = 65;
    return view('pages.welcome',[
        'trainee_name'=>$name,
        'trainee_id'=>$id,
        'trainee_round'=>$round]);
});
Route::get('/about', function () {
    return view('pages.about');
});
Route::get('/home', function () {
    return view('pages.home');
});
Route::get('/students', function () {
    $students = [
    [
        'name' => 'Tanjila',
        'id' => 1,
        'round' => 65
],
    [
        'name' => 'Anika',
        'id' => 2,
        'round' => 65
],
    [
        'name' => 'Nabila',
        'id' => 3,
        'round' => 65
],
];
    return view('pages.students.index',[
      'students'=> $students
    ]);

});
Route::get('/student/{id}', function ($id) {
        $students = [
    [
        'name' => 'Tanjila',
        'id' => 1,
        'round' => 65
],
    [
        'name' => 'Anika',
        'id' => 2,
        'round' => 65
],
    [
        'name' => 'Nabila',
        'id' => 3,
        'round' => 65
],];
    $student = $students[$id - 1];
    return view('pages.students.show', compact('student'));
});
