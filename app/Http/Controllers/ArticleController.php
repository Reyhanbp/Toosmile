<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $articles = Article::query()->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('summary', 'like', "%{$search}%")))
            ->with('categories')->latest()->paginate(10)->withQueryString();
        return view('pages.admin.articles.index', ['title' => __('Article Data'), 'articles' => $articles, 'search' => $search]);
    }

    public function create(): View
    {
        return view('pages.admin.articles.form', ['title' => __('Add Article'), 'article' => new Article(), 'categories' => Category::where('is_active', true)->orderBy('name')->get(), 'isEditing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $categoryIds = $validated['category_ids'];
        unset($validated['category_ids']);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['cover_image_path'] = $request->file('cover_image')?->store('articles', 'public');
        unset($validated['cover_image']);
        $validated['published_at'] = $validated['is_published'] ? ($validated['published_at'] ?: now(config('clinic.timezone', 'Asia/Jakarta'))) : null;
        $article = Article::create($validated);
        $article->categories()->sync($categoryIds);
        return redirect()->route('admin-articles.index')->with('status', __('Article added successfully.'));
    }

    public function edit(Article $article): View
    {
        return view('pages.admin.articles.form', ['title' => __('Edit Article'), 'article' => $article->load('categories'), 'categories' => Category::where('is_active', true)->orWhereHas('articles', fn ($query) => $query->whereKey($article->id))->orderBy('name')->get(), 'isEditing' => true]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $categoryIds = $validated['category_ids'];
        unset($validated['category_ids']);
        $validated['slug'] = $this->uniqueSlug($validated['title'], $article->id);
        unset($validated['cover_image']);
        if ($request->hasFile('cover_image')) {
            $oldImage = $article->cover_image_path;
            $validated['cover_image_path'] = $request->file('cover_image')->store('articles', 'public');
        }
        $validated['published_at'] = $validated['is_published'] ? ($validated['published_at'] ?: $article->published_at ?: now(config('clinic.timezone', 'Asia/Jakarta'))) : null;
        $article->update($validated);
        $article->categories()->sync($categoryIds);
        if (isset($oldImage)) Storage::disk('public')->delete($oldImage);
        return redirect()->route('admin-articles.index')->with('status', __('Article updated successfully.'));
    }

    public function destroy(Article $article): RedirectResponse
    {
        $image = $article->cover_image_path;
        $article->delete();
        if ($image) Storage::disk('public')->delete($image);
        return redirect()->route('admin-articles.index')->with('status', __('Article deleted successfully.'));
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer', 'exists:categories,id'],
            'summary' => ['required', 'string', 'max:1000'], 'content' => ['required', 'string', 'max:50000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'read_minutes' => ['required', 'integer', 'min:1', 'max:120'], 'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $suffix = 2;
        while (Article::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }
}
