<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with([
                'products' => fn ($query) => $query
                    ->where('is_available', true)
                    ->orderBy('name')
                    ->with('options'),
            ])
            ->get();

        return Inertia::render('Menu/Index', [
            'categories' => $categories,
        ]);
    }
}