<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Wishlist;
use App\Models\CartItem;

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
        View::composer('*', function ($view) {
            try {
                if (!app()->bound('global_categories_cache')) {
                    $cats = Schema::hasTable('categories')
                        ? Category::whereNull('parent_id')->with('subcategories')->orderBy('name')->get()
                        : collect();
                    app()->instance('global_categories_cache', $cats);
                }
                $view->with('globalCategories', app('global_categories_cache'));

                if (!app()->bound('global_wishlist_ids_cache')) {
                    $wIds = [];
                    if (Auth::check() && Schema::hasTable('wishlists')) {
                        $wIds = Wishlist::where('user_id', Auth::id())->pluck('product_id')->map(fn ($id) => (int) $id)->toArray();
                    } else {
                        $wIds = array_values(array_unique(array_map('intval', session()->get('wishlist', []))));
                    }
                    app()->instance('global_wishlist_ids_cache', $wIds);
                }
                $wishlistIds = app('global_wishlist_ids_cache');
                $view->with('globalWishlistIds', $wishlistIds);
                $view->with('globalWishlistCount', count($wishlistIds));

                if (!app()->bound('global_cart_count_cache')) {
                    $cCount = (Auth::check() && Schema::hasTable('cart_items'))
                        ? CartItem::where('user_id', Auth::id())->whereHas('product')->count()
                        : count(session()->get('cart', []));
                    app()->instance('global_cart_count_cache', $cCount);
                }
                $view->with('globalCartCount', app('global_cart_count_cache'));
            } catch (\Throwable $e) {
                $view->with('globalCategories', collect());
                $view->with('globalWishlistIds', []);
                $view->with('globalWishlistCount', 0);
                $view->with('globalCartCount', 0);
            }
        });
    }
}
