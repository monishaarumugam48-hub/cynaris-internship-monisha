<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /** GET /articles : list all */
    public function index(): View
    {
        $title = 'Articles';
        // with('category') loads the relationship in one extra query (avoids the N+1 problem)
        $articles = Article::with('category')->latest()->get();

        return view('articles.index', compact('title', 'articles'));
    }

    /** GET /articles/create : empty form */
    public function create(): View
    {
        $title = 'New Article';
        $categories = Category::orderBy('name')->get();

        return view('articles.create', compact('title', 'categories'));
    }

    /** POST /articles : save a new article */
    public function store(Request $request): RedirectResponse
    {
        $article = Article::create($this->validateArticle($request));

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article created successfully.');
    }

    /** GET /articles/{article} : route model binding gives us the Article */
    public function show(Article $article): View
    {
        $title = $article->title;
        $article->load('category');

        // Uses the hasMany relationship: other articles in the same category
        $related = $article->category->articles()
            ->where('id', '!=', $article->id)
            ->limit(3)
            ->get();

        return view('articles.show', compact('title', 'article', 'related'));
    }

    /** GET /articles/{article}/edit : form filled with the current values */
    public function edit(Article $article): View
    {
        $title = 'Edit Article';
        $categories = Category::orderBy('name')->get();

        return view('articles.edit', compact('title', 'article', 'categories'));
    }

    /** PUT/PATCH /articles/{article} : save changes */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $article->update($this->validateArticle($request));

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article updated successfully.');
    }

    /** DELETE /articles/{article} : remove */
    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article deleted.');
    }

    /** Shared validation rules for store() and update() */
    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'author' => ['required', 'string', 'min:2', 'max:50'],
            'status' => ['required', 'in:draft,published'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
    }
}