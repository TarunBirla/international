<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Company;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\Wishlist;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        $email = $request->query('email', '');
        return view('auth.login', compact('email'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');
        $guestCart = session()->get('cart', []);
        $guestWishlist = session()->get('wishlist', []);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status === 'suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been suspended. Please contact Mart support.']);
            }

            $this->syncGuestCartAndWishlist($user, $guestCart, $guestWishlist);

            $intended = session()->get('url.intended', '');
            if (str_contains($intended, '/cart/add') || str_contains($intended, '/wishlist/toggle')) {
                session()->forget('url.intended');
            }

            return redirect()->intended($this->getDashboardUrl($user))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        $role = $request->query('role', 'buyer');
        return view('auth.register', compact('role'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:50',
            'role' => 'required|in:buyer,supplier',
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            // Company fields
            'company_name' => 'required|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'country' => $validated['country'],
            'city' => $validated['city'] ?? null,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        Company::create([
            'user_id' => $user->id,
            'company_name' => $validated['company_name'],
            'slug' => Str::slug($validated['company_name']) . '-' . rand(100, 999),
            'business_type' => $validated['business_type'] ?? ($validated['role'] === 'supplier' ? 'manufacturer' : 'distributor'),
            'country' => $validated['country'],
            'city' => $validated['city'] ?? null,
            'tax_id' => $validated['tax_id'] ?? null,
            'is_verified' => false,
        ]);

        $guestCart = session()->get('cart', []);
        $guestWishlist = session()->get('wishlist', []);

        Auth::login($user);

        $this->syncGuestCartAndWishlist($user, $guestCart, $guestWishlist);

        return redirect()->intended($this->getDashboardUrl($user))
            ->with('success', 'Welcome to Mart, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully.');
    }

    /**
     * Merge guest session cart & wishlist into database so items persist across logout/login
     */
    protected function syncGuestCartAndWishlist(User $user, array $guestCart, array $guestWishlist): void
    {
        if (!empty($guestCart) && Schema::hasTable('cart_items')) {
            foreach ($guestCart as $pId => $data) {
                $product = Product::find($pId);
                if (!$product) {
                    continue;
                }

                $qty = max(1, (int) ($data['quantity'] ?? 1));
                $existing = CartItem::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->first();

                if ($existing) {
                    $existing->quantity += $qty;
                    $existing->unit_price = $product->getEffectivePriceForQuantity($existing->quantity);
                    $existing->save();
                } else {
                    CartItem::create([
                        'user_id' => $user->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $product->getEffectivePriceForQuantity($qty),
                    ]);
                }
            }
            session()->forget('cart');
        }

        if (!empty($guestWishlist) && Schema::hasTable('wishlists')) {
            foreach ($guestWishlist as $pId) {
                $productId = (int) $pId;
                if (Product::where('id', $productId)->exists()) {
                    Wishlist::firstOrCreate([
                        'user_id' => $user->id,
                        'product_id' => $productId,
                    ]);
                }
            }
            session()->forget('wishlist');
        }
    }

    public function getDashboardUrl(User $user): string
    {
        return match ($user->role) {
            'super_admin', 'admin' => route('admin.dashboard'),
            'supplier' => route('supplier.dashboard'),
            'logistics_partner' => route('logistics.dashboard'),
            'customs_partner' => route('customs.dashboard'),
            default => route('buyer.dashboard'),
        };
    }

    public function redirectBasedOnRole(User $user)
    {
        return redirect($this->getDashboardUrl($user));
    }
}
