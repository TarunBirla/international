<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Wishlist;
use App\Models\CartItem;
use App\Models\Message;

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
                    $wIds = (Auth::check() && Schema::hasTable('wishlists'))
                        ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->map(fn ($id) => (int) $id)->toArray()
                        : [];
                    app()->instance('global_wishlist_ids_cache', $wIds);
                }
                $wishlistIds = app('global_wishlist_ids_cache');
                $view->with('globalWishlistIds', $wishlistIds);
                $view->with('globalWishlistCount', count($wishlistIds));

                if (!app()->bound('global_cart_ids_cache')) {
                    $cIds = (Auth::check() && Schema::hasTable('cart_items'))
                        ? CartItem::where('user_id', Auth::id())->whereHas('product')->pluck('product_id')->map(fn ($id) => (int) $id)->unique()->values()->toArray()
                        : [];
                    app()->instance('global_cart_ids_cache', $cIds);
                }
                $cartProductIds = app('global_cart_ids_cache');
                $view->with('globalCartProductIds', $cartProductIds);
                $view->with('globalCartCount', count($cartProductIds));

                if (!app()->bound('global_unread_messages_cache')) {
                    $unreadMsgs = (Auth::check() && Schema::hasTable('messages'))
                        ? Message::where('receiver_id', Auth::id())->where('is_read', false)->count()
                        : 0;
                    app()->instance('global_unread_messages_cache', (int) $unreadMsgs);
                }
                $view->with('globalUnreadMessagesCount', app('global_unread_messages_cache'));
            } catch (\Throwable $e) {
                $view->with('globalCategories', collect());
                $view->with('globalWishlistIds', []);
                $view->with('globalWishlistCount', 0);
                $view->with('globalCartProductIds', []);
                $view->with('globalCartCount', 0);
                $view->with('globalUnreadMessagesCount', 0);
            }
        });
    }
}
