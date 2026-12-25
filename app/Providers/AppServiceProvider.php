<?php

namespace App\Providers;

use App\Models\ResortContent;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        // Kebijakan password untuk semua akun admin/staff
        Password::defaults(function () {
            $rule = Password::min(10)->letters()->mixedCase()->numbers();

            // Di production, tolak password yang pernah bocor (cek ke haveibeenpwned, anonim/k-anonymity)
            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });

        // Bagikan data Contact Info (diatur di admin) ke semua halaman publik,
        // supaya nomor WhatsApp di semua tombol ikut berubah saat admin mengubahnya.
        View::composer(
            ['home', 'profil', 'fasilitas', 'kamar', 'kamarLaut', 'contact'],
            function ($view) {
                static $siteContact = null;

                if ($siteContact === null) {
                    $siteContact = Schema::hasTable('resort_contents')
                        ? (ResortContent::first() ?? new ResortContent())
                        : new ResortContent();
                }

                $view->with('siteContact', $siteContact);
                $view->with('waNumber', $siteContact->primaryWhatsappDigits() ?? '6285388882379');
            }
        );
    }
}
