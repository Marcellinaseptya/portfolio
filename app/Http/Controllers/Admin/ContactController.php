<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('admin.contacts.index', ['contacts' => SocialLink::orderBy('sort_order')->orderBy('id')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.contacts.form', ['contact' => new SocialLink()]);
    }

    public function store(Request $request): RedirectResponse
    {
        SocialLink::create($this->validated($request));
        return redirect()->route('admin.contacts.index')->with('status', 'Kontak berhasil ditambahkan.');
    }

    public function edit(SocialLink $contact): View
    {
        return view('admin.contacts.form', compact('contact'));
    }

    public function update(Request $request, SocialLink $contact): RedirectResponse
    {
        $contact->update($this->validated($request));
        return redirect()->route('admin.contacts.index')->with('status', 'Kontak berhasil diperbarui.');
    }

    public function destroy(SocialLink $contact): RedirectResponse
    {
        $contact->delete();
        return back()->with('status', 'Kontak berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'value' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:2048', 'regex:/^(https?:\/\/|mailto:|tel:)/i'],
            'icon_class' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9 -]+$/i'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_visible' => ['required', 'boolean'],
        ]);
    }
}
