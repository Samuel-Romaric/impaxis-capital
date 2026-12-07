<?php

namespace App\Http\Controllers\Dashboard\Actuality;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    //
    public function categoryCreate() 
    {
        return view('back.actuality.category.create');
    }

    public function categoryStore(Request $request) 
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['string'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }
        
        $created = Category::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
        ]);

        if (is_null($created)) {
            return to_route('admin.categories.all')
            ->with('error', 'Une erreur est survenu, veillez réssayer !');
        }

        return to_route('admin.categories.all')
            ->with('success', "Catégorie enregistré avec succès.");
    }

    public function categoryEdit(int $item_id, string $slug) 
    {
        if (!is_null($item_id)) {
            $item = Category::where('id', $item_id)->where('slug', $slug)->first();
            
            return view('back.actuality.category.edit', compact('item'));
        }
    }

    public function categoryUpdate(Request $request) 
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['string'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $item = Category::where('id', $request->item_id)->first();
        
        $updated = $item->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
        ]);

        if (!$updated) {
            return to_route('admin.categories.all')
            ->with('error', "Une erreur est survenu, veillez réssayer !");
        }

        return to_route('admin.categories.all')
            ->with('success', "Catégorie modifiée avec succès.");
    }

    public function categoryDelete(Request $request) 
    {
        if (!is_null($request->item_id)) {
            $item = Category::where('id', $request->item_id)->first();

            $item->delete();

            return to_route('admin.categories.all')
            ->with('success', "Catégorie supprimé avec succès.");
        }

        return to_route('admin.categories.all')
            ->with('success', "Une erreur est survenue, veillez rééssayer.");
    }
}
