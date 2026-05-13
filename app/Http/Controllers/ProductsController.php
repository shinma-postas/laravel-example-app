<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ProductsController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('Products', [
            'title' => '商品一覧ページ',
            'itemCount' => 5,
        ]);
    }
}
