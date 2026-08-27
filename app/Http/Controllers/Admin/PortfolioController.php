<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Common categories for portfolios.
     */
    public static array $categories = [
        'Corporate & Workwear',
        'Brand Maklon & Streetwear',
        'Medical & Hospital',
        'Hospitality & F&B',
        'Custom Technical Textiles',
    ];

    /**
     * Display a listing of portfolios.
     */
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $portfolios = Portfolio::query()
            ->when($category && $category !== 'all', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('client', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = self::$categories;

        return view('admin.portfolios.index', compact('portfolios', 'categories', 'category', 'search'));
    }

    /**
     * Show the form for creating a new portfolio.
     */
    public function create(): View
    {
        $categories = self::$categories;

        return view('admin.portfolios.create', compact('categories'));
    }

    /**
     * Store a newly created portfolio in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'client' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'image_path' => ['nullable', 'url', 'max:500'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('portfolios', 'public');
            $validated['image_path'] = Storage::url($path);
        }

        unset($validated['image']);

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Item portofolio berhasil ditambahkan.');
    }

    /**
     * Display the specified portfolio.
     */
    public function show(Portfolio $portfolio): View
    {
        return view('admin.portfolios.show', compact('portfolio'));
    }

    /**
     * Show the form for editing the specified portfolio.
     */
    public function edit(Portfolio $portfolio): View
    {
        $categories = self::$categories;

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    /**
     * Update the specified portfolio in storage.
     */
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'client' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'image_path' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->hasFile('image')) {
            // Delete old uploaded image if stored locally
            if ($portfolio->image_path && str_starts_with($portfolio->image_path, '/storage/portfolios/')) {
                $oldPath = str_replace('/storage/', '', $portfolio->image_path);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('portfolios', 'public');
            $validated['image_path'] = Storage::url($path);
        }

        unset($validated['image']);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Item portofolio berhasil diperbarui.');
    }

    /**
     * Remove the specified portfolio from storage.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if ($portfolio->image_path && str_starts_with($portfolio->image_path, '/storage/portfolios/')) {
            $oldPath = str_replace('/storage/', '', $portfolio->image_path);
            Storage::disk('public')->delete($oldPath);
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Item portofolio berhasil dihapus.');
    }
}
