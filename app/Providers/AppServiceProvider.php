<?php

namespace App\Providers;

use App\Models\Frontend\UserNotificationModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(
            \App\Repositories\Admin\HotelRepositoryInterface::class,
            \App\Repositories\Admin\HotelRepository::class
        );
        $this->app->bind(
            \App\Repositories\Admin\ProvinceRepositoryInterface::class,
            \App\Repositories\Admin\ProvinceRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['frontend.partials.header', 'frontend.partials.header_app'], function ($view) {
            $currentGuest = Auth::user() ?: Auth::guard('guest')->user();
            $unreadNotifCount = 0;
            $recentNotifications = collect();
            if ($currentGuest) {
                $unreadNotifCount = UserNotificationModel::where('guest_id', $currentGuest->id)
                    ->where('is_read', 0)
                    ->count();
                $recentNotifications = UserNotificationModel::where('guest_id', $currentGuest->id)
                    ->orderBy('id', 'desc')
                    ->take(4)
                    ->get();
            }
            $view->with(compact('currentGuest', 'unreadNotifCount', 'recentNotifications'));
        });
    }
}
