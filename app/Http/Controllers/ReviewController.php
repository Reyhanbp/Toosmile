<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $reviews = Review::query()->when($search !== '', fn ($query) => $query->where('reviewer_name', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%"))->latest()->paginate(10)->withQueryString();
        return view('pages.admin.reviews.index', ['title' => __('Review Data'), 'reviews' => $reviews, 'search' => $search]);
    }

    public function create(): View
    {
        return view('pages.admin.reviews.form', ['title' => __('Add Review'), 'review' => new Review(), 'isEditing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        Review::create($request->validate($this->rules()));
        return redirect()->route('admin-reviews.index')->with('status', __('Review added successfully.'));
    }

    public function edit(Review $review): View
    {
        return view('pages.admin.reviews.form', ['title' => __('Edit Review'), 'review' => $review, 'isEditing' => true]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $review->update($request->validate($this->rules()));
        return redirect()->route('admin-reviews.index')->with('status', __('Review updated successfully.'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();
        return redirect()->route('admin-reviews.index')->with('status', __('Review deleted successfully.'));
    }

    private function rules(): array
    {
        return ['reviewer_name' => ['required', 'string', 'max:150'], 'reviewer_label' => ['nullable', 'string', 'max:120'], 'content' => ['required', 'string', 'max:2000'], 'rating' => ['required', 'integer', 'min:1', 'max:5'], 'is_active' => ['required', 'boolean']];
    }
}
