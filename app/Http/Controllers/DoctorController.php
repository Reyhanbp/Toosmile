<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $doctors = Doctor::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.doctors.index', [
            'title' => __('Doctor Data'),
            'doctors' => $doctors,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.doctors.form', [
            'title' => __('Add Doctor'),
            'doctor' => new Doctor(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(true));
        $validated['photo_path'] = $request->file('photo')->store('doctors', 'public');
        unset($validated['photo']);

        Doctor::create($validated);

        return redirect()->route('admin-doctors.index')->with('status', __('Doctor added successfully.'));
    }

    public function edit(Doctor $doctor): View
    {
        return view('pages.admin.doctors.form', [
            'title' => __('Edit Doctor'),
            'doctor' => $doctor,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate($this->rules(false, $doctor));
        unset($validated['photo']);

        if ($request->hasFile('photo')) {
            $oldPhoto = $doctor->photo_path;
            $validated['photo_path'] = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->update($validated);

        if (isset($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('admin-doctors.index')->with('status', __('Doctor updated successfully.'));
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $photoPath = $doctor->photo_path;
        $doctor->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin-doctors.index')->with('status', __('Doctor deleted successfully.'));
    }

    private function rules(bool $photoRequired, ?Doctor $doctor = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'specialty' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('doctors', 'email')->ignore($doctor?->id)],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'operating_days' => ['required', 'array', 'min:1'],
            'operating_days.*' => ['required', 'string', Rule::in(array_keys(Doctor::weekdays())), 'distinct'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ];
    }
}
