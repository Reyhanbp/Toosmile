<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $weekEnd = $today->copy()->addDays(7);

        return view('pages.dashboard.ecommerce', [
            'title' => __('Dashboard'),
            'todayBookings' => Booking::query()->whereDate('preferred_date', $today)->count(),
            'upcomingBookingsCount' => Booking::query()->whereBetween('preferred_date', [$today, $weekEnd])->count(),
            'totalBookings' => Booking::query()->count(),
            'activeDoctors' => Doctor::query()->where('is_active', true)->count(),
            'upcomingBookings' => Booking::query()->with('doctor')->whereBetween('preferred_date', [$today, $weekEnd])->orderBy('preferred_date')->orderBy('preferred_time')->limit(6)->get(),
            'recentBookings' => Booking::query()->with('doctor')->latest()->limit(6)->get(),
            'contentCounts' => [
                ['label' => __('Services'), 'count' => Service::query()->where('is_active', true)->count(), 'route' => 'admin-services.index', 'icon' => 'fa-tooth'],
                ['label' => __('Doctors'), 'count' => Doctor::query()->where('is_active', true)->count(), 'route' => 'admin-doctors.index', 'icon' => 'fa-user-doctor'],
                ['label' => __('Published articles'), 'count' => Article::query()->visibleOnWebsite()->count(), 'route' => 'admin-articles.index', 'icon' => 'fa-newspaper'],
                ['label' => __('Active promotions'), 'count' => Promotion::query()->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today))->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today))->count(), 'route' => 'admin-promotions.index', 'icon' => 'fa-tags'],
                ['label' => __('Active reviews'), 'count' => Review::query()->where('is_active', true)->count(), 'route' => 'admin-reviews.index', 'icon' => 'fa-star'],
            ],
        ]);
    }
}
