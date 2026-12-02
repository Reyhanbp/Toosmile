<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $services = Service::query()->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('pages.admin.services.index', ['title' => __('Service Data'), 'services' => $services, 'search' => $search]);
    }

    public function create(): View
    {
        return view('pages.admin.services.form', ['title' => __('Add Service'), 'service' => new Service(), 'isEditing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($request->validate($this->rules()));
        return redirect()->route('admin-services.index')->with('status', __('Service added successfully.'));
    }

    public function edit(Service $service): View
    {
        return view('pages.admin.services.form', ['title' => __('Edit Service'), 'service' => $service, 'isEditing' => true]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($request->validate($this->rules()));
        return redirect()->route('admin-services.index')->with('status', __('Service updated successfully.'));
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('admin-services.index')->with('status', __('Service deleted successfully.'));
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'icon_key' => ['required', Rule::in(array_keys(Service::icons()))],
            'price_label' => ['nullable', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
