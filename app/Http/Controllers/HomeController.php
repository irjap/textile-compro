<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Setting;
use Illuminate\Contracts\Support\Renderable;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index(): Renderable
    {
        $portfolioCount = Portfolio::count();
        $articleCount = Article::count();
        $inquiryCount = Inquiry::count();
        $pendingInquiryCount = Inquiry::where('status', Inquiry::STATUS_PENDING)->count();
        $settings = Setting::pluck('value', 'key')->toArray();

        $recentPortfolios = Portfolio::latest()->take(5)->get();
        $recentArticles = Article::latest()->take(5)->get();
        $recentInquiries = Inquiry::latest()->take(5)->get();

        return view('home', compact(
            'portfolioCount',
            'articleCount',
            'inquiryCount',
            'pendingInquiryCount',
            'settings',
            'recentPortfolios',
            'recentArticles',
            'recentInquiries'
        ));
    }
}
