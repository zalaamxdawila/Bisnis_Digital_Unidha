<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Navigation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class SiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share site settings and navigation with all views
        View::composer('*', function ($view) {
            $siteSettings = Cache::remember('site_settings', 3600, function () {
                if (Schema::hasTable('settings')) {
                    try {
                        return Setting::allAsArray();
                    } catch (\Exception $e) {
                        return [];
                    }
                }
                return [];
            });

            $headerNav = collect();
            $footerNav = collect();

            if (Schema::hasTable('navigations')) {
                try {
                    $headerNav = Navigation::active()
                        ->topLevel()
                        ->byLocation('header')
                        ->with(['children' => function($q) {
                            $q->active()->orderBy('sort_order');
                        }])
                        ->orderBy('sort_order')
                        ->get();

                    $footerNav = Navigation::active()
                        ->topLevel()
                        ->byLocation('footer')
                        ->with(['children' => function($q) {
                            $q->active()->orderBy('sort_order');
                        }])
                        ->orderBy('sort_order')
                        ->get();
                } catch (\Exception $e) {
                    $headerNav = collect();
                    $footerNav = collect();
                }
            }

            $view->with('siteSettings', $siteSettings ?? []);
            $view->with('headerNav', $headerNav ?? collect());
            $view->with('footerNav', $footerNav ?? collect());
            if (!isset($view->getData()['errors'])) {
                $view->with('errors', session()->get('errors') ?: new \Illuminate\Support\ViewErrorBag());
            }
        });
    }
}
