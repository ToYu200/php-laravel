<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $path = public_path('articles.json');
        $articles = [];
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $articles = json_decode($json, true) ?: [];
        }

        return view('welcome', compact('articles'));
    }

    public function gallery($id)
    {
        $path = public_path('articles.json');
        $articles = [];
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $articles = json_decode($json, true) ?: [];
        }

        if (!isset($articles[$id])) {
            abort(404);
        }

        $item = $articles[$id];
        return view('gallery', compact('item'));
    }
}
