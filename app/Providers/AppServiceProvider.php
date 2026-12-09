<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Message;
use App\Models\Proposal;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::defaultView('partials.pagination');

        // Hak akses: admin = semua; operator = dokumen, usulan, pesan
        Gate::define('admin', fn (User $u) => $u->role === Role::Admin);

        // Data bersama halaman publik
        View::composer(['components.layouts.public', 'public.*'], function ($view) {
            $view->with('site', Setting::site());
            $view->with('menuCategories', Category::menu());
        });

        // Lencana menu panel (pesan belum dibaca, usulan menunggu)
        View::composer('components.layouts.admin', function ($view) {
            $view->with('site', Setting::site());
            $view->with('badges', [
                'pesan' => Message::whereNull('read_at')->count(),
                'usulan' => Proposal::pending()->count(),
            ]);
        });
    }
}
