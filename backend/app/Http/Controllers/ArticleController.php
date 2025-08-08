<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Make sure to import Auth

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('published_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('published_at', '<=', $request->input('end_date'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('source_name')) {
            $query->where('source_name', $request->input('source_name'));
        }

        // Add user preference filtering if logged in
        if (Auth::check()) {
            $user = Auth::user();

            if (!empty($user->preferred_categories)) {
                $query->whereIn('category', $user->preferred_categories);
            }

            if (!empty($user->preferred_sources)) {
                $query->whereIn('source_name', $user->preferred_sources);
            }
        }

        // Pagination: default 10 per page, can be changed with ?per_page=XX
        $perPage = $request->input('per_page', 10);

        $articles = $query->orderBy('published_at', 'desc')->paginate($perPage);

        return response()->json($articles);
    }
}
