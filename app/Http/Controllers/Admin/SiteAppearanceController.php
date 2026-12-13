<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteAsset;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteAppearanceController extends Controller
{
    public function index(): View
    {
        $assets = SiteAsset::query()->pluck('path', 'asset_key');
        $settings = SiteSetting::query()
            ->whereIn('setting_key', collect(config('health.social_links'))->keys()->map(fn (string $slug): string => 'social-'.$slug))
            ->pluck('value', 'setting_key');
        $specialtyImagePaths = collect(config('health.specialties'))
            ->keys()
            ->mapWithKeys(fn (string $slug): array => [$slug => $assets->get('specialty-'.$slug)]);
        $serviceImagePaths = collect(config('health.services'))
            ->keys()
            ->mapWithKeys(fn (string $slug): array => [$slug => $assets->get('service-'.$slug)]);

        return view('admin.site-appearance.index', [
            'logoPath' => $assets->get('logo'),
            'oraAvatarPath' => $assets->get('ora-avatar'),
            'homeHeroPath' => $assets->get('home-hero'),
            'specialties' => config('health.specialties'),
            'specialtyImagePaths' => $specialtyImagePaths,
            'services' => config('health.services'),
            'serviceImagePaths' => $serviceImagePaths,
            'socialLinkFields' => config('health.social_links'),
            'socialLinkValues' => collect(config('health.social_links'))
                ->keys()
                ->mapWithKeys(fn (string $slug): array => [$slug => $settings->get('social-'.$slug)]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'];
        $rules = [
            'logo' => [...$imageRules, 'max:2048', 'dimensions:min_width=100,min_height=40'],
            'ora_avatar' => [...$imageRules, 'max:2048', 'dimensions:min_width=96,min_height=96'],
            'home_hero' => [...$imageRules, 'max:4096', 'dimensions:min_width=600,min_height=400'],
        ];

        foreach (array_keys(config('health.specialties')) as $slug) {
            $rules["specialty_images.{$slug}"] = [...$imageRules, 'max:4096', 'dimensions:min_width=600,min_height=400'];
        }

        foreach (array_keys(config('health.services')) as $slug) {
            $rules["service_images.{$slug}"] = [...$imageRules, 'max:4096', 'dimensions:min_width=600,min_height=400'];
        }

        foreach (array_keys(config('health.social_links')) as $slug) {
            $rules['social_'.$slug] = ['nullable', 'url:http,https', 'max:255'];
        }

        $validated = $request->validate($rules);
        $uploads = [
            'logo' => $validated['logo'] ?? null,
            'ora-avatar' => $validated['ora_avatar'] ?? null,
            'home-hero' => $validated['home_hero'] ?? null,
        ];

        foreach (array_keys(config('health.specialties')) as $slug) {
            $uploads['specialty-'.$slug] = $validated['specialty_images'][$slug] ?? null;
        }

        foreach (array_keys(config('health.services')) as $slug) {
            $uploads['service-'.$slug] = $validated['service_images'][$slug] ?? null;
        }

        foreach ($uploads as $assetKey => $upload) {
            if ($upload === null) {
                continue;
            }

            $asset = SiteAsset::query()->firstOrNew(['asset_key' => $assetKey]);
            $previousPath = $asset->path;
            $asset->path = $upload->store('site-assets', 'public');
            $asset->save();

            if ($previousPath !== null) {
                Storage::disk('public')->delete($previousPath);
            }
        }

        foreach (array_keys(config('health.social_links')) as $slug) {
            $field = 'social_'.$slug;

            if (! $request->exists($field)) {
                continue;
            }

            $settingKey = 'social-'.$slug;
            $value = $validated[$field] ?? null;

            if (blank($value)) {
                SiteSetting::query()->where('setting_key', $settingKey)->delete();

                continue;
            }

            SiteSetting::query()->updateOrCreate(
                ['setting_key' => $settingKey],
                ['value' => $value],
            );
        }

        return redirect()->route('admin.site-appearance.index')->with('status', 'Site appearance updated.');
    }
}
