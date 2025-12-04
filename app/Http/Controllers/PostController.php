<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post; // <-- Diperbaiki: Dihapus backslash-nya
use Illuminate\Http\Request;


class PostController extends Controller
{
    public function index()
    {
        // Pastikan Model Post sudah memiliki Query Scope 'filter' jika Anda menggunakannya
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }
}