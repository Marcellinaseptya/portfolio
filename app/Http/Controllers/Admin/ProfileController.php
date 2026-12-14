<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortfolioImages;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use HandlesPortfolioImages;

    public function edit(): View
    {
        return view('admin.profile.edit', ['profile' => Profile::firstOrCreate(['id' => 1], [
            'name' => 'Portfolio Owner',
            'hero_description' => 'Backend Developer',
            'about_description' => '',
        ])]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::firstOrCreate(['id' => 1], [
            'name' => 'Portfolio Owner', 'hero_description' => 'Backend Developer', 'about_description' => '',
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'hero_description' => ['required', 'string', 'max:255'],
            'about_description' => ['required', 'string', 'max:10000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldImage = $profile->hero_image;
        unset($data['hero_image']);
        $profile->fill($data);
        $newImage = $this->storeImage($request->file('hero_image'));
        if ($newImage) {
            $profile->hero_image = $newImage;
        }
        $profile->save();
        if ($newImage) {
            $this->deleteManagedImage($oldImage);
        }

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}
