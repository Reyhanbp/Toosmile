<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $promotions = Promotion::query()->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")))
            ->orderByDesc('created_at')->paginate(10)->withQueryString();
        return view('pages.admin.promotions.index', ['title' => __('Promotion Data'), 'promotions' => $promotions, 'search' => $search]);
    }

    public function create(): View
    {
        return view('pages.admin.promotions.form', ['title' => __('Add Promotion'), 'promotion' => new Promotion(), 'isEditing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        Promotion::create($request->validate($this->rules()));
        return redirect()->route('admin-promotions.index')->with('status', __('Promotion added successfully.'));
    }

    public function edit(Promotion $promotion): View
    {
        return view('pages.admin.promotions.form', ['title' => __('Edit Promotion'), 'promotion' => $promotion, 'isEditing' => true]);
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $promotion->update($request->validate($this->rules()));
        return redirect()->route('admin-promotions.index')->with('status', __('Promotion updated successfully.'));
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();
        return redirect()->route('admin-promotions.index')->with('status', __('Promotion deleted successfully.'));
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'offer_label' => ['required', 'string', 'max:180'],
            'icon_key' => ['required', Rule::in(array_keys(Promotion::icons()))],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
