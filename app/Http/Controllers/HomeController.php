<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Company;
use App\Models\User;
use App\Models\Rfq;
use App\Models\City;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Core Product Categories (with images and up to 4 subcategories)
        $coreCategories = Category::whereNull('parent_id')
            ->where('show_on_home', true)
            ->with(['subcategories' => function ($q) {
                $q->where('show_on_home', true)->orderBy('sort_order', 'asc');
            }])
            ->orderBy('sort_order', 'asc')
            ->take(10)
            ->get();

        if ($coreCategories->isEmpty()) {
            $coreCategories = Category::whereNull('parent_id')
                ->with(['subcategories' => function ($q) {
                    $q->orderBy('sort_order', 'asc');
                }])
                ->orderBy('sort_order', 'asc')
                ->take(10)
                ->get();
        }

        // 1.1 Popular Subcategories (8-12 cards with image & name)
        $popularSubcategories = Category::whereNotNull('parent_id')
            ->where('show_on_home', true)
            ->orderBy('sort_order', 'asc')
            ->take(20)
            ->get();

        if ($popularSubcategories->count() < 8) {
            $popularSubcategories = Category::whereNotNull('parent_id')
                ->orderBy('sort_order', 'asc')
                ->take(12)
                ->get();
        }

        // 1.2 Top Cities (8-10 industrial hubs)
        $topCities = City::where('status', 'active')
            ->where('show_on_home', true)
            ->orderBy('sort_order', 'asc')
            ->take(10)
            ->get();

        if ($topCities->count() < 8) {
            $topCities = City::where('status', 'active')
                ->orderBy('sort_order', 'asc')
                ->take(10)
                ->get();
        }

        $allParentCategories = Category::whereNull('parent_id')
            ->with('subcategories')
            ->orderBy('sort_order', 'asc')
            ->get();

        // 2. Featured Products
        $featuredProducts = Product::where('status', 'active')
            ->where('is_featured', true)
            ->with(['company', 'supplier'])
            ->latest()
            ->take(8)
            ->get();

        // 3. Products by Country
        $indiaProducts = Product::where('status', 'active')
            ->where('origin_country', 'India')
            ->with(['company', 'supplier'])
            ->take(4)
            ->get();

        $chinaProducts = Product::where('status', 'active')
            ->where('origin_country', 'China')
            ->with(['company', 'supplier'])
            ->take(4)
            ->get();

        $europeProducts = Product::where('status', 'active')
            ->whereIn('origin_country', ['Germany', 'United Kingdom', 'Italy', 'France'])
            ->with(['company', 'supplier'])
            ->take(4)
            ->get();

        // 4. Verified Suppliers
        $verifiedSuppliers = Company::where('is_verified', true)
            ->whereHas('user', function ($q) {
                $q->where('role', 'supplier');
            })
            ->with(['user', 'products'])
            ->take(6)
            ->get();

        // 5. Recent Public RFQs
        $recentRfqs = Rfq::with(['category', 'buyer'])
            ->latest()
            ->take(4)
            ->get();

        // 6. Platform Stats
        $stats = [
            'products_count' => Product::count(),
            'suppliers_count' => User::where('role', 'supplier')->count(),
            'buyers_count' => User::where('role', 'buyer')->count(),
            'countries_count' => 18,
        ];

        return view('home.index', compact(
            'coreCategories',
            'popularSubcategories',
            'topCities',
            'allParentCategories',
            'featuredProducts',
            'indiaProducts',
            'chinaProducts',
            'europeProducts',
            'verifiedSuppliers',
            'recentRfqs',
            'stats'
        ));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function customs()
    {
        return view('pages.customs');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle quick B2B requirement submissions from home page card or modal (IndiaMART style).
     */
    public function quickRequirement(Request $request)
    {
        // 1. Anti-spam honeypot check
        if ($request->filled('website_url')) {
            return response()->json([
                'success' => false,
                'message' => 'Spam detected. Submission rejected.'
            ], 422);
        }

        // 2. Validate inputs
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity'     => 'required|numeric|min:1',
            'unit'         => 'nullable|string|max:50',
            'name'         => 'required|string|max:255',
            'mobile'       => 'required|string|min:7|max:25',
            'email'        => 'nullable|email|max:255',
            'details'      => 'nullable|string|max:1000',
        ]);

        $rfqNumber = 'REQ-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5));

        // 3. Store lead record in JSON file for instant access & redundancy
        $leadRecord = [
            'rfq_number'   => $rfqNumber,
            'product_name' => $validated['product_name'],
            'quantity'     => $validated['quantity'],
            'unit'         => $validated['unit'] ?? 'Pieces',
            'buyer_name'   => $validated['name'],
            'buyer_mobile' => $validated['mobile'],
            'buyer_email'  => $validated['email'] ?? null,
            'details'      => $validated['details'] ?? null,
            'ip_address'   => $request->ip(),
            'submitted_at' => now()->toDateTimeString(),
        ];

        try {
            $leadsDir = storage_path('app/leads');
            if (!is_dir($leadsDir)) {
                @mkdir($leadsDir, 0755, true);
            }
            $leadsFile = $leadsDir . '/leads.json';
            $leads = file_exists($leadsFile) ? json_decode(file_get_contents($leadsFile), true) : [];
            if (!is_array($leads)) $leads = [];
            array_unshift($leads, $leadRecord);
            @file_put_contents($leadsFile, json_encode($leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } catch (\Throwable $e) {
            \Log::warning('Leads JSON logging failed: ' . $e->getMessage());
        }

        // 4. Also create RFQ in database if Rfq model is accessible
        try {
            if (class_exists(\App\Models\Rfq::class)) {
                $category = \App\Models\Category::whereNull('parent_id')->first();
                \App\Models\Rfq::create([
                    'rfq_number'               => $rfqNumber,
                    'buyer_id'                 => \Illuminate\Support\Facades\Auth::id() ?? 1,
                    'category_id'              => $category ? $category->id : null,
                    'product_name'             => $validated['product_name'],
                    'quantity'                 => $validated['quantity'],
                    'unit'                     => $validated['unit'] ?? 'Pieces',
                    'target_price'             => null,
                    'currency'                 => 'INR',
                    'destination_country'      => 'India',
                    'technical_specifications' => "Quick Requirement:\n" .
                                                  "Buyer: " . $validated['name'] . "\n" .
                                                  "Phone: " . $validated['mobile'] . "\n" .
                                                  "Email: " . ($validated['email'] ?? 'Not provided') . "\n" .
                                                  "Details: " . ($validated['details'] ?? 'None'),
                    'status'                   => 'open',
                ]);
            }
        } catch (\Throwable $e) {
            \Log::info('Quick requirement fallback to leads.json: ' . $e->getMessage());
        }

        return response()->json([
            'success'    => true,
            'message'    => 'Thank you! Your requirement has been posted successfully. Verified suppliers will contact you shortly.',
            'rfq_number' => $rfqNumber,
        ]);
    }
}
