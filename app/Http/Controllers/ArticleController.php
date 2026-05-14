<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'handle' => $request->query('handle', 'guest'),
            'page' => $request->query('page', 1),
            'q' => $request->query('q', ''),
        ]);
    }

    public function show($id)
    {
        return response()->json(['articleId' => $id,]);
    }

    public function showByCategory($category, $id)
    {
        return response()->json([
            'category' => $category,
            'id' => $id,
        ]);
    }

    public function create()
    {
        return Inertia::render('Articles/Create');
    }

    public function store(Request $request)
    {
        return Inertia::render('Articles/Show', [
            'article' => [
                'title' => $request->input('title'),
                'author' => $request->input('author'),
                'content' => $request->input('content'),
                'is_published' => $request->boolean('is_published'),
            ]
        ]);
    }
}
