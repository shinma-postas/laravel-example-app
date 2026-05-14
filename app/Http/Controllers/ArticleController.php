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
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'author' => 'required|string|max:25',
            'content' => 'required|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        return Inertia::render('Articles/Show', ['article' => $validated]);
    }
}
