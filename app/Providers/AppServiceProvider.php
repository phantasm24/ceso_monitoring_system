<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use App\Models\Document;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $pendingCount = 0;

            if (Session::has('role')) {
                $role = Session::get('role');

                $pendingCount = Document::whereIn('status', ['pending', 'resubmitted'])
                    ->whereHas('submitter', function ($query) use ($role) {
                        $query->where('college', $role);
                    })->count();
            }

            $view->with('pendingCount', $pendingCount);
        });      
    }
}
