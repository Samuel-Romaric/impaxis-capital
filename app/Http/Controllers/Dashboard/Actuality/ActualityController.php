<?php

namespace App\Http\Controllers\Dashboard\Actuality;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class ActualityController extends Controller
{
    //
    public function actualityCreate() 
    {
        $categories = Category::get();
        return view('back.actuality.create', compact('categories'));
    }

    public function actualityStore(Request $request) 
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['string'],
            'short_description' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:published,draft'],
            'category_id' => ['required', 'exists:categories,id'],
            'post_cover' => ['nullable', 'image', 'max:5120'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $post = Post::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'category_id' => $validated['category_id'],
            'author_id' => Auth::user()->id,
        ]);

        if ($request->hasFile('post_cover')) {
            $post->addMediaFromRequest('post_cover')->toMediaCollection('post_cover');
        }

        return to_route('admin.actualities.all')
            ->with('success', "L’article a été enregistré avec succès.");
    }

    public function actualityEdit(int $item_id) 
    {
        $item = Post::where('id', $item_id)->first();
        
        if (!is_null($item)) {
            $categories = Category::orderBy('created_at', 'DESC')->get();
            return view('back.actuality.edit', compact('item', 'categories'));
        }

        return to_route('admin.actualities.all')
            ->with('error', "Article introuvable");
    }

    public function actualityUpdate(Request $request) 
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['string'],
            'short_description' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:published,draft'],
            'category_id' => ['required', 'exists:categories,id'],
            'post_cover' => ['nullable', 'image', 'max:5120'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $item = Post::where('id', $request->item_id)->first();
        
        $updated = $item->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'category_id' => $validated['category_id'],
        ]);

        if (!$updated) {
            return to_route('admin.actualities.all')
            ->with('error', "Une erreur est survenu, veillez réssayer !");
        }

        if ($request->hasFile('post_cover')) {
            $item->addMediaFromRequest('post_cover')->toMediaCollection('post_cover');
        }

        return to_route('admin.actualities.all')
            ->with('success', "L’article a été enregistré avec succès.");
    }

    public function categoryDelete(Request $request) 
    {
        if (!is_null($request->item_id)) {
            $item = Post::where('id', $request->item_id)->first();

            $item->delete();

            return to_route('admin.actualities.all')
            ->with('success', "L’article a été supprimé avec succès.");
        }

        return to_route('admin.actualities.all')
            ->with('success', "Une erreur est survenue, veillez rééssayer.");
    }
}
