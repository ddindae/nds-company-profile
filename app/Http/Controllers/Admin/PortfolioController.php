<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::with('category')->latest()->paginate(8);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'client_name' => ['required', 'string', 'max:120'],
            'project_date' => ['required', 'date'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        // Generate slug SEO unik
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(4));
        $validated['is_featured'] = $request->boolean('is_featured');

        // Proses upload gambar jika ada file yang dikirim
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek portofolio "' . $validated['title'] . '" berhasil ditambahkan!');
    }

    public function edit(Portfolio $portfolio): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'client_name' => ['required', 'string', 'max:120'],
            'project_date' => ['required', 'date'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        // Jika Admin mengunggah gambar baru, hapus gambar lama dari storage
        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail && Storage::disk('public')->exists($portfolio->thumbnail)) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek portofolio "' . $portfolio->title . '" berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        // Hapus file fisik thumbnail dari server sebelum menghapus record database
        if ($portfolio->thumbnail && Storage::disk('public')->exists($portfolio->thumbnail)) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }

        $title = $portfolio->title;
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Proyek "' . $title . '" dan file gambarnya berhasil dihapus.');
    }
}