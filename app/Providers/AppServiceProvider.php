<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Services\Assistant\LocalArabicProvider;
use App\Services\Assistant\UnderstandingProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // فهم المساعد محلي حاليًا؛ تبديل المزود بعدين من هنا بس
        $this->app->bind(UnderstandingProvider::class, LocalArabicProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // إعدادات الموقع المحفوظة من اللوحة بتتركّب على افتراضي .env،
        // فالتليفون والبريد وسعر المعاينة ومكان الجامعة بيسمعوا في
        // الموقع كله على طول. قبل أول هجرة، أو لو قاعدة البيانات مش
        // واصلة، الموقع بيكمل بقيم .env من غير ما يقع.
        try {
            if (Schema::hasTable('site_settings')) {
                SiteSetting::applyToConfig();
            }
        } catch (\Throwable $e) {
            // الافتراضي من .env شغال زي ما هو
        }
    }
}
