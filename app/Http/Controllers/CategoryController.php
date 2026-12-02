<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categories = Category::query()->withCount('articles')->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))->orderBy('name')->paginate(10)->withQueryString();
        return view('pages.admin.categories.index', ['title' => __('Category Data'), 'categories' => $categories, 'search' => $search]);
    }

    public function create(): View
    {
        return view('pages.admin.categories.form', ['title' => __('Add Category'), 'category' => new Category(), 'isEditing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        Category::create($validated);
        return redirect()->route('admin-categories.index')->with('status', __('Category added successfully.'));
    }

    public function edit(Category $category): View
    {
        return view('pages.admin.categories.form', ['title' => __('Edit Category'), 'category' => $category, 'isEditing' => true]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate($this->rules($category));
        $validated['slug'] = $this->uniqueSlug($validated['name'], $category->id);
        $category->update($validated);
        return redirect()->route('admin-categories.index')->with('status', __('Category updated successfully.'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return redirect()->route('admin-categories.index')->withErrors(['category' => __('This category is assigned to articles. Remove it from those articles before deleting it.')]);
        }
        $category->delete();
        return redirect()->route('admin-categories.index')->with('status', __('Category deleted successfully.'));
    }

    private function rules(?Category $category = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $suffix = 2;
        while (Category::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }
}
