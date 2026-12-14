<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        return view('admin.skills.index', ['skills' => Skill::orderBy('sort_order')->orderBy('id')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.skills.form', ['skill' => new Skill()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Skill::create($this->validated($request));
        return redirect()->route('admin.skills.index')->with('status', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $skill->update($this->validated($request));
        return redirect()->route('admin.skills.index')->with('status', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();
        return back()->with('status', 'Skill berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'icon_class' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9 -]+$/i'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_visible' => ['required', 'boolean'],
        ]);
    }
}
