<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    //
    public function index()
    {
        return view('back.dashboard');
    }

    public function actualityAll(Request $request) 
    {
        $query = Post::orderBy('created_at', 'DESC')->with('category')->latest();

            if ($request->filled('lang')) {
                $query->where('lang', $request->lang);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('q')) {
                $query->where('title', 'like', '%' . $request->q . '%');
            }

            $actualities = $query->paginate(10)->withQueryString();

        return view('back.actuality.index', compact('actualities'));
    }

    public function categoryAll(Request $request) 
    {
        $query = Category::orderBy('created_at', 'DESC')->latest();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%');
        }
        
        $categories = $query->paginate(10)->withQueryString();

        return view('back.actuality.category.index', compact('categories'));
    }

    public function usersAll(Request $request) 
    {
        $query = User::where('id', '!=', Auth::id())->orderBy('created_at', 'DESC')->latest();

            if ($request->filled('is_blocked')) {
                $query->where('is_blocked', $request->is_blocked);
            }

            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            if ($request->filled('q')) {
                $query->where('name', 'like', '%' . $request->q . '%')
                    ->OrWhere('firstname', 'like', '%' . $request->q . '%');
            }

            $users = $query->paginate(10)->withQueryString();

        return view('back.users.index', compact('users'));
    }
}
