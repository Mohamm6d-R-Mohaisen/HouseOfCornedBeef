<?php

namespace App\Providers;

use App\Models\About;
use App\Models\Category;
use App\Models\Setting;
use App\Services\CheckoutService;
use App\Services\Payment\PaymentGateways\PaymentGatewayManager;
use App\Services\Payment\PaymentGateways\TelrGateway;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\Section;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if(env('APP_SECURE')){
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            $settings = new Setting();
            // $shared_categories = Category::active()->get()->take(5);

            // if(auth()->check()){
            //     $user = auth()->user();
            // }

            // $cart_count = getCartCountFromCookies();
            // if (getCartCountFromCookies() > 0) {
            //     $cart_count = session('cart_count', getCartCountFromCookies());
            // } else
            // if(auth()->check() && auth()->user()->cart){ 
            //     $cart_count = auth()->user()->cart->products->count();
            // }
 
            $shared_about = About::with(['openingHours' => function ($query) {
                            $query->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
                        }])->first();

            $view->with([
                'settings' => $settings,
            

                'shared_about' => $shared_about,
                // 'shared_cart_count' => $cart_count,
            ]);
        });
    }
}
