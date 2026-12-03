<?php

namespace App\Providers;

use App\Models\Instrumento;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('partials.destaque', function ($view) {
            $atual = request()->route('instrumento');
            $idAtual = $atual instanceof Instrumento ? $atual->id : null;

            $view->with('destaque', Instrumento::with('categoria')
                ->when($idAtual, fn ($q) => $q->whereKeyNot($idAtual))
                ->inRandomOrder()
                ->first());
        });
    }
}
