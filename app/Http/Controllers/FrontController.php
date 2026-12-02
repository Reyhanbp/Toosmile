<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorPageSetting;
use App\Models\Service;
use App\Models\ServicePageSetting;
use App\Models\Promotion;
use App\Models\PromotionPageSetting;
use App\Models\Article;
use App\Models\ArticlePageSetting;
use App\Models\Review;
use App\Models\ReviewPageSetting;
use App\Models\AboutPageSetting;
use App\Models\BookingPageSetting;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        return view('pages.frontend.index', [
            'homeSettings' => HomePageSetting::current(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->limit(3)->get(),
            'doctors' => Doctor::query()->where('is_active', true)->orderBy('name')->limit(3)->get(),
            'promotions' => Promotion::query()->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhereDate('starts_at', '<=', today()))->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))->latest()->limit(3)->get(),
            'articles' => Article::query()->visibleOnWebsite()->with(['categories' => fn ($query) => $query->where('is_active', true)])->orderByRaw('published_at IS NULL DESC')->latest('published_at')->limit(6)->get(),
            'reviews' => Review::query()->where('is_active', true)->latest()->limit(3)->get(),
            'aboutSettings' => AboutPageSetting::current(),
        ]);
    }
    public function layanan()
    {
        return view('pages.frontend.layanan', [
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'pageSettings' => ServicePageSetting::current(),
        ]);
    }
    public function dokter()
    {
        return view('pages.frontend.dokter', [
            'doctors' => Doctor::query()->where('is_active', true)->orderBy('name')->get(),
            'pageSettings' => DoctorPageSetting::current(),
        ]);
    }
    public function artikel()
    {
        return view('pages.frontend.artikel', [
            'articles' => Article::query()->visibleOnWebsite()->with(['categories' => fn ($query) => $query->where('is_active', true)])->orderByRaw('published_at IS NULL DESC')->latest('published_at')->paginate(12),
            'pageSettings' => ArticlePageSetting::current(),
        ]);
    }
    public function showArticle(string $slug)
    {
        $article = Article::query()->visibleOnWebsite()->with(['categories' => fn ($query) => $query->where('is_active', true)])->where('slug', $slug)->firstOrFail();
        return view('pages.frontend.artikel-detail', ['article' => $article]);
    }
    public function promosi()
    {
        return view('pages.frontend.promosi', [
            'promotions' => Promotion::query()->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhereDate('starts_at', '<=', today()))->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))->latest()->get(),
            'pageSettings' => PromotionPageSetting::current(),
        ]);
    }
    public function ulasan()
    {
        return view('pages.frontend.ulasan', [
            'reviews' => Review::query()->where('is_active', true)->latest()->get(),
            'pageSettings' => ReviewPageSetting::current(),
        ]);
    }
    public function about()
    {
        return view('pages.frontend.about', [
            'pageSettings' => AboutPageSetting::current(),
        ]);
    }
    public function booking()
    {
        return view('pages.frontend.booking', [
            'doctors' => Doctor::query()->where('is_active', true)->orderBy('name')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'pageSettings' => BookingPageSetting::current(),
        ]);
    }
}
