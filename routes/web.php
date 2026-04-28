<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;




// // Index
// Route::get('/posts', function(){
//     $posts = session('posts', []);
//     return view('posts.index', ['posts' => $posts]);
// })->name('posts.index');

// // Create
// Route::get('/posts/create', function(){
//     return view('posts.create');
// })->name('posts.create');

// //Store
// Route::post('/posts', function(Request $request){
//     $request->validate(
//     [
//         'title' => ['required'],
//         'body' => ['required']
//     ]
//     );
//     $posts = session('posts', []);
//     $newId = count($posts) + 1;
//     $posts[$newId] = [
//         'id' => $newId,
//         'title' => $request->input('title'),
//         'body' => $request->input('body')
//     ];

//     session(['posts'=> $posts]);
//     return redirect()->route('posts.index');
// })->name('posts.store');


// // Show
// Route::get('/posts/{id}', function(int $id){
//     $posts = session('posts', []);
//     if (!isset($posts[$id])) {
//         return redirect()->route('posts.index');
//     }
//     return view('posts.show', ['post' => $posts[$id]]);
// })->name('posts.show');



// // Edit
// Route::get('/posts/{id}/edit', function(int $id){
//     $posts = session('posts', []);
//     if (!isset($posts[$id])) {
//         return redirect()->route('posts.index');
//     }
//     return view('posts.edit', ['post' => $posts[$id]]);
// })->name('posts.edit');


// // Updata
// Route::put('/posts/{id}', function(int $id, Request $request){
//     $request->validate([
//         'title' => ['required'],
//         'body' => ['required']
//     ]);
//     $posts = session('posts', []);
//     if (!isset($posts[$id])) {
//         return redirect()->route('posts.index');
//     }
//     $posts[$id]['title'] = $request->input('title');
//     $posts[$id]['body'] = $request->input('body');
//     session(['posts'=> $posts]);
//     return redirect()->route('posts.show', $id);
// })->name('posts.update');


// // Delete

// Route::delete('/posts/{id}', function(int $id){
//     $posts = session('posts', []);
    
//     if (isset($posts[$id])){
//         unset($posts[$id]);
//         session(['posts' => $posts]);
//         return redirect()->route('posts.index');
//     } else {
//         return redirect()->route('posts.index');
//     }
// })->name('posts.destroy');


Route::resource('posts', PostController::class);
Route::patch('posts/{post}/restore', [PostController::class, 'restore'])->name('posts.restore');
