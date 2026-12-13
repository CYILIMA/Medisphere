<?php

namespace App\Providers;

use App\Models\SiteAsset;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function (ViewInstance $view): void {
            $view->with('siteLogoPath', SiteAsset::query()->where('asset_key', 'logo')->value('path'));
            $view->with('oraAvatarPath', SiteAsset::query()->where('asset_key', 'ora-avatar')->value('path'));

            $settings = SiteSetting::query()
                ->whereIn('setting_key', collect(config('health.social_links'))->keys()->map(fn (string $slug): string => 'social-'.$slug))
                ->pluck('value', 'setting_key');

            $view->with('socialLinks', collect(array_keys(config('health.social_links')))
                ->mapWithKeys(fn (string $slug): array => [$slug => $settings->get('social-'.$slug)])
                ->filter());
        });
    }
}
