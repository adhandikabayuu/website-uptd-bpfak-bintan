<?php

namespace App\Providers;

use App\Models\Kontak;
use App\Models\Pengaturan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer(['layouts.*', 'partials.*', 'home', 'kontak', 'admin.auth.login'], function ($view) {
            // Disimpan pada request agar hanya sekali query per halaman.
            $atribut = request()->attributes;
            if (! $atribut->has('situs')) {
                $atribut->set('situs', Pengaturan::first() ?? new Pengaturan(['nama_situs' => config('app.name'), 'nama_singkat' => config('app.name')]));
                $atribut->set('kontak', Kontak::first() ?? new Kontak());
            }
            $view->with('situs', $atribut->get('situs'))->with('kontak', $atribut->get('kontak'));
        });
    }
}
