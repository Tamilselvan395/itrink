<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = RecipeCategory::withCount('recipes')->get();
        $query = Recipe::published()->with(['category', 'product']);

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $recipes = $query->latest()->paginate(9)->withQueryString();

        return view('recipes.index', compact('recipes', 'categories'));
    }

    public function show(string $slug): View
    {
        $recipe = Recipe::published()
            ->with(['category', 'product'])
            ->where('slug', $slug)
            ->firstOrFail();

        $moreRecipes = Recipe::published()
            ->where('id', '!=', $recipe->id)
            ->take(3)
            ->get();

        return view('recipes.show', compact('recipe', 'moreRecipes'));
    }
}
