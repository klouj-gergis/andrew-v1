<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

Route::get('/', function () {
   // $ideas = session()->get('ideas', []);
    $ideas = Idea::all();
   return view('ideas.index', [
        'ideas' => $ideas
    ]);
});

Route::get('/ideas/{idea}', function (Idea $idea) {

   return view('ideas.show', [
        'idea' => $idea
    ]);
});

Route::get('/ideas/{idea}/edit', function (Idea $idea) {

   return view('ideas.edit', [
        'idea' => $idea
    ]);
});

Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('description'),
    ]);
    return redirect("/ideas/{$idea->id}");    
});

Route::get('/about', function (){
    return view('about');
});

Route::get('/contact', function (){
    return view('contact');
});

Route::post('/ideas', function (){
    $idea = request('description');
    Idea::create([
        'description' => $idea,
        'state' => "pending",
    ]);
    return redirect('/');
});

Route::delete('/delete-ideas', function (){
    Idea::truncate();
    
    return redirect('/');
});