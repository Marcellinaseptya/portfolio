<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortfolioImages;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    use HandlesPortfolioImages;

    public function index(): View
    {
        return view('admin.achievements.index', ['achievements' => Achievement::orderBy('sort_order')->orderBy('id')->paginate(12)]);
    }

    public function create(): View
    {
        return view('admin.achievements.form', ['achievement' => new Achievement()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $image = $request->file('image');
        unset($data['image']);
        $achievement = Achievement::create($data);
        $achievement->image_path = $this->storeImage($image);
        $achievement->save();

        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.form', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $this->validated($request);
        $image = $request->file('image');
        unset($data['image']);
        $oldImage = $achievement->image_path;
        $achievement->fill($data);
        $newImage = $this->storeImage($image);
        if ($newImage) {
            $achievement->image_path = $newImage;
        }
        $achievement->save();
        if ($newImage) {
            $this->deleteManagedImage($oldImage);
        }

        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $imagePath = $achievement->image_path;
        $achievement->delete();
        $this->deleteManagedImage($imagePath);
        return back()->with('status', 'Prestasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'organizer' => ['nullable', 'string', 'max:180'],
            'date_label' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_visible' => ['required', 'boolean'],
        ]);
    }
}
