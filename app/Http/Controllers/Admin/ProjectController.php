<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortfolioImages;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use HandlesPortfolioImages;

    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::with('technologies')->orderBy('sort_order')->orderBy('id')->paginate(12)]);
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $image = $request->file('image');
        $technologies = $this->parseTechnologies($data['technologies'] ?? '');
        unset($data['image'], $data['technologies']);

        DB::transaction(function () use ($data, $image, $technologies): void {
            $project = Project::create($data);
            $project->image_path = $this->storeImage($image);
            $project->save();
            foreach ($technologies as $technology) {
                $project->technologies()->create(['name' => $technology]);
            }
        });

        return redirect()->route('admin.projects.index')->with('status', 'Projek berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        $project->load('technologies');
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request);
        $image = $request->file('image');
        $technologies = $this->parseTechnologies($data['technologies'] ?? '');
        unset($data['image'], $data['technologies']);

        $oldImage = $project->image_path;
        $newImage = DB::transaction(function () use ($data, $image, $project, $technologies): ?string {
            $project->fill($data);
            $newImage = $this->storeImage($image);
            if ($newImage) {
                $project->image_path = $newImage;
            }
            $project->save();
            $project->technologies()->delete();
            foreach ($technologies as $technology) {
                $project->technologies()->create(['name' => $technology]);
            }
            return $newImage;
        });
        if ($newImage) {
            $this->deleteManagedImage($oldImage);
        }

        return redirect()->route('admin.projects.index')->with('status', 'Projek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $imagePath = $project->image_path;
        $project->delete();
        $this->deleteManagedImage($imagePath);
        return back()->with('status', 'Projek berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'demo_url' => ['nullable', 'url', 'max:2048'],
            'technologies' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_visible' => ['required', 'boolean'],
        ]);
    }

    private function parseTechnologies(string $input): array
    {
        $names = preg_split('/[,\r\n]+/', $input) ?: [];
        $names = array_map('trim', $names);
        $names = array_filter($names, fn (string $name) => $name !== '');

        $unique = [];
        foreach ($names as $name) {
            $unique[mb_strtolower($name)] ??= $name;
        }

        return array_values($unique);
    }
}
