<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        $this->forceRootWhenPortStripped();
    }

    /**
     * OSPanel/nginx proksi Host portini kesib yuboradi — PHP so'rovni
     * 80-port deb ko'radi. APP_URL dagi host mos kelsa va unda port
     * bo'lsa, root URL ni APP_URL dan tiklaymiz (faqat lokal muhitda).
     */
    protected function forceRootWhenPortStripped(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $appUrl = config('app.url');
        if (! is_string($appUrl) || $appUrl === '') {
            return;
        }

        $request = request();
        if (parse_url($appUrl, PHP_URL_HOST) !== $request->getHost()) {
            return;
        }

        $appPort = parse_url($appUrl, PHP_URL_PORT);
        $reqPort = (int) $request->getPort();
        if ($appPort && in_array($reqPort, [80, 443], true) && $reqPort !== (int) $appPort) {
            URL::forceRootUrl(rtrim($appUrl, '/'));
        }
    }
}
