<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

class Post {
    public static function all() {
        return [
        [
            "id" => 1,
            "slug" => "post-1",
            "title" => "Post 1",
            "author" => "John Doe",
            "date" => "2022-01-01",
            "body" => "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore architecto veritatis nobis nostrum ratione error in non suscipit tenetur numquam exercitationem, asperiores assumenda eius eaque corporis minus sed laborum cum?"
        ],
        [
            "id"=> 2,
            "title" => "Post 2",
            "slug"=> "post-2",
            "author" => "Jane Doe",
            "date"=> "2026-01-02",
            "body" => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Cumque nulla natus, totam ullam aperiam voluptatum ad expedita perspiciatis temporibus tempore. In deserunt explicabo culpa corrupti dicta eum, porro enim magni."
        ]
    ];
    }
}

Route::get('/', function () {
    return view('home', [
        "title" => "Home"]);
});
Route::get('/posts', function () {
    
    $posts = Post::all();
    return view('posts', [
        "title" => "Blog", 'posts' => $posts]);
});

Route::get('/post/{slug}', function ($slug) {
    $posts = Post::all();

    $post = Arr::first($posts, function ($post) use ($slug) {
        return $post['slug'] == $slug;
    });
    return view('post', [
        "title" => "Single Post", 'post' => $post]);
});

Route::get('/about', function () {
    return view('about', [
        "title" => "About"]);
});

Route::get('/contact', function () {
    return view('contact', [
        "title" => "Contact"]);
});

