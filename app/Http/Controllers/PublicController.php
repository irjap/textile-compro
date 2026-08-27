<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Switch application language session.
     */
    public function switchLocale(string $locale): RedirectResponse
    {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }

    /**
     * Get associative array of all settings for views.
     */
    protected function getSettings(): array
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    /**
     * Display the Homepage.
     */
    public function home(): View
    {
        $settings = $this->getSettings();
        $portfolios = Portfolio::latest()->take(6)->get();
        $articles = Article::latest()->take(3)->get();

        return view('pages.home', compact('settings', 'portfolios', 'articles'));
    }

    /**
     * Display the About Us & Factory Capacity page.
     */
    public function about(): View
    {
        $settings = $this->getSettings();
        $totalPortfolios = Portfolio::count();

        return view('pages.about', compact('settings', 'totalPortfolios'));
    }

    /**
     * Display the Portfolio gallery.
     */
    public function portfolio(Request $request): View
    {
        $settings = $this->getSettings();
        $category = $request->query('category');

        $query = Portfolio::latest();
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        $portfolios = $query->get();
        $categories = Portfolio::select('category')->distinct()->pluck('category')->toArray();

        return view('pages.portfolio', compact('settings', 'portfolios', 'categories', 'category'));
    }

    /**
     * Display Articles / Textile Insights list.
     */
    public function articles(): View
    {
        $settings = $this->getSettings();
        $articles = Article::latest()->paginate(9);

        return view('pages.articles', compact('settings', 'articles'));
    }

    /**
     * Display single Article detail.
     */
    public function articleDetail(string $slug): View
    {
        $settings = $this->getSettings();
        $article = Article::where('slug', $slug)->firstOrFail();
        $relatedArticles = Article::where('id', '!=', $article->id)->latest()->take(3)->get();

        return view('pages.article-detail', compact('settings', 'article', 'relatedArticles'));
    }

    /**
     * Display Contact & RFQ inquiry page.
     */
    public function contact(): View
    {
        $settings = $this->getSettings();

        return view('pages.contact', compact('settings'));
    }

    /**
     * Handle RFQ / Inquiry form submission.
     */
    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company' => 'nullable|string|max:150',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:30',
            'service_type' => 'required|string|max:100',
            'quantity' => 'nullable|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        // In a production environment, send notification email or save to DB inquiry table
        // Here we simulate successful processing and return with a rich flash message
        return redirect()->route('public.contact')->with(
            'success',
            'Terima kasih, '.e($validated['name']).'! Permintaan penawaran / konsultasi Anda telah berhasil dikirim. Tim perwakilan komersial Texforge akan menghubungi nomor '.e($validated['phone']).' dalam waktu 1x24 jam kerja.'
        );
    }
}
