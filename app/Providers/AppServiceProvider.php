<?php

namespace App\Providers;

use Illuminate\{
    Support\ServiceProvider,
    Support\Facades\DB
};
use Illuminate\Pagination\Paginator;
use App\Models\Menu;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        view()->composer('*', function ($view) {
            $data = $view->getData();
            
            // Load setting if not already provided
            if (!isset($data['setting'])) {
                $setting = Setting::first();
            } else {
                $setting = $data['setting'];
            }
            
            if ($setting) {
                $setting->cookie_text = 'This is a demo cookie text.';
            } else {
                $setting = (object)['cookie_text' => 'This is a demo cookie text.'];
            }
            
            $view->with('setting', $setting);
            
            // Inject menus if not already provided
            if (!isset($data['menus'])) {
                $menus = Menu::first();
                $view->with('menus', $menus);
            }
        });

    }
}
