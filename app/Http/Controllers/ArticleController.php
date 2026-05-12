<?php

namespace App\Http\Controllers;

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
}
