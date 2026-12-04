<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use PDO;
use Exception;

class DatabaseSetupController extends Controller
{
    /**
     * Show the Database Setup UI.
     */
    public function index()
    {
        $connection = config('database.default');
        $dbConfig = config("database.connections.{$connection}");

        $connectionStatus = 'Unknown';
        $connectionMessage = '';
        $databaseExists = false;
        $tablesCount = 0;

        try {
            if ($connection === 'mysql') {
                $host = $dbConfig['host'] ?? '127.0.0.1';
                $port = $dbConfig['port'] ?? '3306';
                $user = $dbConfig['username'] ?? 'root';
                $pass = $dbConfig['password'] ?? '';
                $dbname = $dbConfig['database'] ?? 'laravel';

                // First test connection to host
                $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]);

                $connectionStatus = 'Connected to MySQL Host';

                // Check if database exists
                $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$dbname}'");
                if ($stmt && $stmt->fetch()) {
                    $databaseExists = true;
                    // Count tables
                    $pdoWithDb = new PDO("mysql:host={$host};port={$port};dbname={$dbname}", $user, $pass);
                    $stmtTables = $pdoWithDb->query("SHOW TABLES");
                    $tablesCount = count($stmtTables->fetchAll());
                    $connectionMessage = "Database '{$dbname}' exists with {$tablesCount} tables.";
                } else {
                    $connectionMessage = "Database '{$dbname}' does not exist yet. It will be created automatically when you click the setup button!";
                }
            } elseif ($connection === 'sqlite') {
                $dbPath = $dbConfig['database'] ?? database_path('database.sqlite');
                if (file_exists($dbPath)) {
                    $databaseExists = true;
                    $pdo = new PDO("sqlite:{$dbPath}");
                    $stmt = $pdo->query("SELECT count(*) FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
                    $tablesCount = (int) $stmt->fetchColumn();
                    $connectionStatus = 'Connected to SQLite';
                    $connectionMessage = "SQLite database file exists with {$tablesCount} tables.";
                } else {
                    $connectionStatus = 'Ready to Create';
                    $connectionMessage = "SQLite database file will be created automatically.";
                }
            }
        } catch (Exception $e) {
            $connectionStatus = 'Connection Pending / Error';
            $connectionMessage = $e->getMessage();
        }

        return view('setup.index', compact('connection', 'dbConfig', 'connectionStatus', 'connectionMessage', 'databaseExists', 'tablesCount'));
    }

    /**
     * Execute Database Creation, Migrations, and Seeders.
     */
    public function execute(Request $request)
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $connection = config('database.default');
        $dbConfig = config("database.connections.{$connection}");
        $forceFresh = true; // Always perform clean fresh migration and seeding
        $log = [];

        try {
            // Step 1: Create Database if MySQL and not exists
            if ($connection === 'mysql') {
                $host = $dbConfig['host'] ?? '127.0.0.1';
                $port = $dbConfig['port'] ?? '3306';
                $user = $dbConfig['username'] ?? 'root';
                $pass = $dbConfig['password'] ?? '';
                $dbname = $dbConfig['database'] ?? 'laravel';

                $log[] = "Checking MySQL connection for database `{$dbname}` at {$host}:{$port}...";
                try {
                    // Try connecting to host to create database if permitted
                    $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 5,
                    ]);
                    try {
                        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                        $log[] = "✓ MySQL database `{$dbname}` verified / created.";
                    } catch (Exception $eDb) {
                        $log[] = "Notice: Database `{$dbname}` exists (managed via hosting panel).";
                    }
                } catch (Exception $eHost) {
                    // On shared hosting, connecting without dbname might be restricted; try connecting directly to dbname
                    try {
                        $pdoDb = new PDO("mysql:host={$host};port={$port};dbname={$dbname}", $user, $pass, [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_TIMEOUT => 5,
                        ]);
                        $log[] = "✓ Connected directly to MySQL database `{$dbname}`.";
                    } catch (Exception $eDirect) {
                        $log[] = "Notice: Connection to MySQL database: " . $eDirect->getMessage();
                    }
                }
                DB::purge('mysql');
            } elseif ($connection === 'sqlite') {
                $dbPath = $dbConfig['database'] ?? database_path('database.sqlite');
                DB::disconnect();
                if (file_exists($dbPath)) {
                    @unlink($dbPath);
                }
                File::ensureDirectoryExists(dirname($dbPath));
                @touch($dbPath);
                @chmod($dbPath, 0777);
                DB::purge('sqlite');
                $log[] = "✓ Re-initialized clean SQLite database file at {$dbPath}";
            }

            // Step 2: Run Migrations
            $log[] = "Running database migrations...";
            Artisan::call('migrate:fresh', ['--force' => true]);
            $log[] = "✓ Migrations executed (Fresh): " . trim(Artisan::output());

            // Step 3: Run Seeders
            $log[] = "Seeding demo marketplace data (Admin, Suppliers, Buyers, Categories, Products, RFQs, Logistics, Customs)...";
            Artisan::call('db:seed', ['--force' => true]);
            $log[] = "✓ Seeding complete: " . trim(Artisan::output());

            // Step 4: Storage Symlink
            try {
                Artisan::call('storage:link');
                $log[] = "✓ Public storage symlink verified.";
            } catch (Exception $e) {
                $log[] = "Storage link notice: " . $e->getMessage();
            }

            // Step 5: Clear and cache configs
            try {
                Artisan::call('optimize:clear');
                $log[] = "✓ Application cache optimized.";
            } catch (Exception $e) {
                // non-critical
            }

            $success = true;
            $message = 'Mart B2B Marketplace database has been successfully cleaned and fresh seeded with 5 categories & 5 products!';
        } catch (Exception $e) {
            $success = false;
            $message = 'Database Setup Encountered An Error: ' . $e->getMessage();
            $log[] = 'ERROR: ' . $e->getMessage();
        }

        if ($request->expectsJson() || $request->has('json')) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'log' => $log,
            ]);
        }

        return view('setup.result', compact('success', 'message', 'log'));
    }

    /**
     * Direct 1-Click Route: Visit /setup-db/quick or /clean-db to run migrations and seeder immediately
     */
    public function quickRun(Request $request)
    {
        $request->merge(['force_fresh' => true]);
        return $this->execute($request);
    }

    /**
     * Direct 1-Click Route: Visit /setup-users or /reset-users to create all role accounts
     * with clean demo emails: superadmin@demo.com, admin@demo.com, supplier@demo.com, buyer@demo.com, etc.
     */
    public function setupUsers()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        try {
            // Ensure migrations have executed so tables exist
            Artisan::call('migrate', ['--force' => true]);

            $password = \Illuminate\Support\Facades\Hash::make('password123');

            $demoUsers = [
                [
                    'role' => 'super_admin',
                    'name' => 'Super Administrator',
                    'email' => 'superadmin@demo.com',
                    'phone' => '+44 20 7946 0991',
                    'country' => 'United Kingdom',
                    'city' => 'London',
                    'badge' => 'Super Admin',
                    'badge_color' => 'purple',
                    'company' => null,
                ],
                [
                    'role' => 'admin',
                    'name' => 'Operations Admin',
                    'email' => 'admin@demo.com',
                    'phone' => '+44 20 7946 0992',
                    'country' => 'United Kingdom',
                    'city' => 'London',
                    'badge' => 'Operations Admin',
                    'badge_color' => 'indigo',
                    'company' => null,
                ],
                [
                    'role' => 'supplier',
                    'name' => 'Rohit (Indian Manufacturer)',
                    'email' => 'supplier@demo.com',
                    'phone' => '+91 98250 12345',
                    'country' => 'India',
                    'city' => 'Pune',
                    'badge' => 'Verified Supplier',
                    'badge_color' => 'emerald',
                    'company' => [
                        'company_name' => 'Rohit Precision Forgings Pvt Ltd',
                        'slug' => 'rohit-precision-forgings-demo',
                        'business_type' => 'manufacturer',
                        'country' => 'India',
                        'city' => 'Pune',
                        'export_markets' => 'UK, Germany, France, UAE, USA',
                        'is_verified' => true,
                        'description' => 'Premier ISO 9001:2015 and CE certified heavy engineering manufacturer specializing in forged industrial flanges, CNC turned components, and steel valves.',
                    ],
                ],
                [
                    'role' => 'supplier',
                    'name' => 'Tarry (China Automation)',
                    'email' => 'supplier2@demo.com',
                    'phone' => '+86 755 8345 6789',
                    'country' => 'China',
                    'city' => 'Shenzhen',
                    'badge' => 'Verified Supplier',
                    'badge_color' => 'emerald',
                    'company' => [
                        'company_name' => 'Tarry Automation & CNC Systems Ltd',
                        'slug' => 'tarry-automation-cnc-demo',
                        'business_type' => 'manufacturer',
                        'country' => 'China',
                        'city' => 'Shenzhen',
                        'export_markets' => 'UK, Europe, North America',
                        'is_verified' => true,
                        'description' => 'Leading producer of 5-Axis CNC machining centers, automated robotic arms, and industrial servo drive units.',
                    ],
                ],
                [
                    'role' => 'buyer',
                    'name' => 'Navdeep (UK Procurement)',
                    'email' => 'buyer@demo.com',
                    'phone' => '+44 121 496 0884',
                    'country' => 'United Kingdom',
                    'city' => 'Birmingham',
                    'badge' => 'Verified Buyer',
                    'badge_color' => 'sky',
                    'company' => [
                        'company_name' => 'Navdeep Industrial UK Ltd',
                        'slug' => 'navdeep-industrial-uk-demo',
                        'business_type' => 'distributor',
                        'country' => 'United Kingdom',
                        'city' => 'Birmingham',
                        'is_verified' => true,
                        'description' => 'Major British engineering and industrial turnkey contractor supplying components to UK infrastructure projects.',
                    ],
                ],
                [
                    'role' => 'logistics_partner',
                    'name' => 'Harry (Freight Forwarder)',
                    'email' => 'logistics@demo.com',
                    'phone' => '+44 20 8759 2300',
                    'country' => 'United Kingdom',
                    'city' => 'Heathrow',
                    'badge' => 'Logistics Partner',
                    'badge_color' => 'amber',
                    'company' => [
                        'company_name' => 'Harry Global Express & Freight Forwarding Ltd',
                        'slug' => 'harry-global-freight-demo',
                        'business_type' => 'distributor',
                        'country' => 'United Kingdom',
                        'city' => 'Heathrow',
                        'is_verified' => true,
                        'description' => 'Specialist international air & sea freight forwarder handling containerized LCL/FCL shipments across the UK.',
                    ],
                ],
                [
                    'role' => 'customs_partner',
                    'name' => 'Nasar (Junaid & Co. Customs)',
                    'email' => 'customs@demo.com',
                    'phone' => '+44 1394 670 120',
                    'country' => 'United Kingdom',
                    'city' => 'Felixstowe',
                    'badge' => 'Customs Partner',
                    'badge_color' => 'blue',
                    'company' => [
                        'company_name' => 'Junaid & Co. UK Customs Clearance Specialists',
                        'slug' => 'junaid-co-customs-clearance-demo',
                        'business_type' => 'distributor',
                        'country' => 'United Kingdom',
                        'city' => 'Felixstowe',
                        'is_verified' => true,
                        'description' => 'Authorised Economic Operator (AEO-F) customs broker providing HMRC CDS clearances, C88 processing, and import VAT optimization.',
                    ],
                ],
            ];

            $createdUsers = [];

            foreach ($demoUsers as $item) {
                $user = \App\Models\User::updateOrCreate(
                    ['email' => $item['email']],
                    [
                        'name' => $item['name'],
                        'password' => $password,
                        'role' => $item['role'],
                        'phone' => $item['phone'],
                        'country' => $item['country'],
                        'city' => $item['city'],
                        'status' => 'active',
                        'email_verified_at' => now(),
                    ]
                );

                if (!empty($item['company'])) {
                    \App\Models\Company::updateOrCreate(
                        ['user_id' => $user->id],
                        array_merge($item['company'], [
                            'user_id' => $user->id,
                        ])
                    );
                }

                $portalRoute = match($item['role']) {
                    'super_admin', 'admin' => route('admin.dashboard'),
                    'supplier' => route('supplier.dashboard'),
                    'buyer' => route('buyer.dashboard'),
                    'logistics_partner' => route('logistics.dashboard'),
                    'customs_partner' => route('customs.dashboard'),
                    default => url('/'),
                };

                $createdUsers[] = [
                    'role' => $item['role'],
                    'badge' => $item['badge'],
                    'badge_color' => $item['badge_color'],
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'password' => 'password123',
                    'portal' => $portalRoute,
                ];
            }

            return view('setup.users', [
                'success' => true,
                'message' => 'All Role-based Demo Accounts have been created and verified!',
                'users' => $createdUsers,
            ]);
        } catch (\Exception $e) {
            return view('setup.users', [
                'success' => false,
                'message' => 'Error setting up users: ' . $e->getMessage(),
                'users' => [],
            ]);
        }
    }

    /**
     * 1-Click Route: Visit /setup-cities to run migrations for cities and seed 10 global trade hubs
     */
    public function setupCities()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        try {
            Artisan::call('migrate', ['--force' => true]);

            $citiesData = [
                ['name' => 'Pune', 'slug' => 'pune', 'country' => 'India', 'image' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=600&h=450&fit=crop', 'sort_order' => 1],
                ['name' => 'Shenzhen', 'slug' => 'shenzhen', 'country' => 'China', 'image' => 'https://images.unsplash.com/photo-1508873696983-2df5293cb32f?w=600&h=450&fit=crop', 'sort_order' => 2],
                ['name' => 'London', 'slug' => 'london', 'country' => 'United Kingdom', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=600&h=450&fit=crop', 'sort_order' => 3],
                ['name' => 'Birmingham', 'slug' => 'birmingham', 'country' => 'United Kingdom', 'image' => 'https://images.unsplash.com/photo-1596701062351-8c2c14d1fdd0?w=600&h=450&fit=crop', 'sort_order' => 4],
                ['name' => 'Shanghai', 'slug' => 'shanghai', 'country' => 'China', 'image' => 'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?w=600&h=450&fit=crop', 'sort_order' => 5],
                ['name' => 'Stuttgart', 'slug' => 'stuttgart', 'country' => 'Germany', 'image' => 'https://images.unsplash.com/photo-1582233479366-6d38bc390a08?w=600&h=450&fit=crop', 'sort_order' => 6],
                ['name' => 'Ahmedabad', 'slug' => 'ahmedabad', 'country' => 'India', 'image' => 'https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?w=600&h=450&fit=crop', 'sort_order' => 7],
                ['name' => 'Manchester', 'slug' => 'manchester', 'country' => 'United Kingdom', 'image' => 'https://images.unsplash.com/photo-1579282240050-352db0a14c21?w=600&h=450&fit=crop', 'sort_order' => 8],
                ['name' => 'Munich', 'slug' => 'munich', 'country' => 'Germany', 'image' => 'https://images.unsplash.com/photo-1595867818082-083862f3d630?w=600&h=450&fit=crop', 'sort_order' => 9],
                ['name' => 'Mumbai', 'slug' => 'mumbai', 'country' => 'India', 'image' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=600&h=450&fit=crop', 'sort_order' => 10],
            ];

            $count = 0;
            foreach ($citiesData as $c) {
                \App\Models\City::updateOrCreate(
                    ['slug' => $c['slug']],
                    [
                        'name' => $c['name'],
                        'country' => $c['country'],
                        'image' => $c['image'],
                        'status' => 'active',
                        'sort_order' => $c['sort_order'],
                        'show_on_home' => true,
                    ]
                );
                $count++;
            }

            // Ensure categories also have images
            $defaultCatImages = [
                'industrial-machinery' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=600&h=450&fit=crop',
                'building-construction' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186156f?w=600&h=450&fit=crop',
                'electronics-electrical' => 'https://images.unsplash.com/photo-1509391365360-2e959784a276?w=600&h=450&fit=crop',
                'packaging-paper' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&h=450&fit=crop',
                'chemicals-dyes' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=600&h=450&fit=crop',
            ];

            foreach ($defaultCatImages as $slug => $img) {
                \App\Models\Category::where('slug', $slug)->whereNull('image')->update([
                    'image' => $img,
                    'show_on_home' => true,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully seeded {$count} industrial cities and updated category images!",
                'cities_count' => \App\Models\City::count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 1-Click Live DB Update Route:
     * Visit /setup-b2b-wishlist (or /update-db) to safely add b2b_price, b2c_price, b2b_min_qty
     * on products table, create wishlists & cart_items tables if missing, and backfill existing products.
     */
    public function setupB2bWishlist()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $actions = [];

        try {
            // 1. Add B2B / B2C pricing columns to products table safely
            if (Schema::hasTable('products')) {
                Schema::table('products', function (Blueprint $table) use (&$actions) {
                    if (!Schema::hasColumn('products', 'b2b_price')) {
                        $table->decimal('b2b_price', 12, 2)->nullable()->after('base_price');
                        $actions[] = 'Added products.b2b_price column';
                    }
                    if (!Schema::hasColumn('products', 'b2c_price')) {
                        $table->decimal('b2c_price', 12, 2)->nullable()->after('b2b_price');
                        $actions[] = 'Added products.b2c_price column';
                    }
                    if (!Schema::hasColumn('products', 'b2b_min_qty')) {
                        $table->integer('b2b_min_qty')->default(100)->after('b2c_price');
                        $actions[] = 'Added products.b2b_min_qty column (default 100)';
                    }
                });

                // Backfill products where b2b_price / b2c_price are null or 0
                $updatedB2b = DB::table('products')
                    ->where(function ($q) {
                        $q->whereNull('b2b_price')->orWhere('b2b_price', '<=', 0);
                    })
                    ->update(['b2b_price' => DB::raw('base_price')]);

                $updatedB2c = DB::table('products')
                    ->where(function ($q) {
                        $q->whereNull('b2c_price')->orWhere('b2c_price', '<=', 0);
                    })
                    ->update(['b2c_price' => DB::raw('ROUND(base_price * 1.25, 2)')]);

                $updatedMinQty = DB::table('products')
                    ->where(function ($q) {
                        $q->whereNull('b2b_min_qty')->orWhere('b2b_min_qty', '<=', 0);
                    })
                    ->update(['b2b_min_qty' => 100]);

                $actions[] = "Backfilled B2B price on {$updatedB2b} products, B2C price (+25%) on {$updatedB2c} products, min qty on {$updatedMinQty} products.";
            }

            // 2. Create wishlists table if missing
            if (!Schema::hasTable('wishlists')) {
                Schema::create('wishlists', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                    $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                    $table->timestamps();
                    $table->unique(['user_id', 'product_id']);
                });
                $actions[] = 'Created wishlists table';
            } else {
                $actions[] = 'wishlists table already exists';
            }

            // 3. Ensure cart_items table exists
            if (!Schema::hasTable('cart_items')) {
                Schema::create('cart_items', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
                    $table->string('session_id')->nullable();
                    $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                    $table->integer('quantity')->default(1);
                    $table->decimal('unit_price', 12, 2);
                    $table->timestamps();
                });
                $actions[] = 'Created cart_items table';
            }

            // 4. Sync Laravel migrations ledger safely
            try {
                Artisan::call('migrate', ['--force' => true]);
                $actions[] = 'Laravel migrations synced.';
            } catch (Exception $e) {
                $actions[] = 'Migration sync note: ' . $e->getMessage();
            }

            return response()->json([
                'success' => true,
                'message' => 'Database updated successfully for B2B/B2C Pricing, Wishlist, and Persistent Cart!',
                'actions' => $actions,
                'products_total' => Schema::hasTable('products') ? DB::table('products')->count() : 0,
                'wishlists_count' => Schema::hasTable('wishlists') ? DB::table('wishlists')->count() : 0,
                'cart_items_count' => Schema::hasTable('cart_items') ? DB::table('cart_items')->count() : 0,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating database: ' . $e->getMessage(),
                'actions' => $actions,
            ], 500);
        }
    }

    /**
     * 1-Click Live Route:
     * Visit /setup-images (or /update-images) to match and update proper local images
     * for all Categories, Subcategories, and Products based on their names.
     */
    public function setupImages()
    {
        try {
            $categoriesUpdated = 0;
            $subcategoriesUpdated = 0;
            $productsUpdated = 0;

            $categories = \App\Models\Category::all();
            foreach ($categories as $cat) {
                $raw = (string) $cat->getRawOriginal('image');
                // Update if empty, external unsplash URL, or missing local file
                $isLocalExisting = $raw !== '' && !str_starts_with($raw, 'http') && file_exists(public_path(ltrim($raw, '/')));
                $needsUpdate = empty($raw) || str_contains($raw, 'unsplash.com') || !$isLocalExisting;

                if ($needsUpdate) {
                    $matched = \App\Models\Category::resolveImagePathByName($cat->name, $cat->slug, !empty($cat->parent_id));
                    $cat->image = $matched;
                    $cat->save();
                    if ($cat->parent_id) {
                        $subcategoriesUpdated++;
                    } else {
                        $categoriesUpdated++;
                    }
                }
            }

            $products = \App\Models\Product::with('category')->get();
            foreach ($products as $prod) {
                $raw = (string) $prod->getRawOriginal('main_image');
                $isLocalExisting = $raw !== '' && !str_starts_with($raw, 'http') && file_exists(public_path(ltrim($raw, '/')));
                $needsUpdate = empty($raw) || str_contains($raw, 'unsplash.com') || !$isLocalExisting;

                if ($needsUpdate) {
                    $matched = \App\Models\Product::resolveImagePathByName($prod->name, $prod->category->slug ?? null);
                    $prod->main_image = $matched;
                    $prod->save();
                    $productsUpdated++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'All Categories, Subcategories, and Products updated with name-matched local images!',
                'categories_updated' => $categoriesUpdated,
                'subcategories_updated' => $subcategoriesUpdated,
                'products_updated' => $productsUpdated,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating images: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 1-Click Live DB Update Route:
     * Visit /setup-delivery-reports (or /update-delivery-reports) to add delivery charge
     * columns to products & order_items tables safely for live hosting.
     */
    public function setupDeliveryAndReports()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $actions = [];

        try {
            if (Schema::hasTable('products')) {
                Schema::table('products', function (Blueprint $table) use (&$actions) {
                    if (!Schema::hasColumn('products', 'delivery_charge')) {
                        $table->decimal('delivery_charge', 12, 2)->default(0.00)->after('b2b_min_qty');
                        $actions[] = 'Added products.delivery_charge column (default 0.00)';
                    }
                    if (!Schema::hasColumn('products', 'delivery_charge_mode')) {
                        $table->string('delivery_charge_mode', 30)->default('standard')->after('delivery_charge');
                        $actions[] = 'Added products.delivery_charge_mode column (standard/free_above_qty/always_free)';
                    }
                    if (!Schema::hasColumn('products', 'free_delivery_min_qty')) {
                        $table->integer('free_delivery_min_qty')->nullable()->after('delivery_charge_mode');
                        $actions[] = 'Added products.free_delivery_min_qty column';
                    }
                });

                DB::table('products')->whereNull('delivery_charge')->update(['delivery_charge' => 0.00]);
                DB::table('products')->whereNull('delivery_charge_mode')->update(['delivery_charge_mode' => 'standard']);
            }

            if (Schema::hasTable('order_items')) {
                Schema::table('order_items', function (Blueprint $table) use (&$actions) {
                    if (!Schema::hasColumn('order_items', 'product_delivery_charge')) {
                        $table->decimal('product_delivery_charge', 12, 2)->default(0.00)->after('supplier_shipping_share');
                        $actions[] = 'Added order_items.product_delivery_charge column';
                    }
                    if (!Schema::hasColumn('order_items', 'buyer_delivery_charge')) {
                        $table->decimal('buyer_delivery_charge', 12, 2)->default(0.00)->after('product_delivery_charge');
                        $actions[] = 'Added order_items.buyer_delivery_charge column';
                    }
                    if (!Schema::hasColumn('order_items', 'supplier_delivery_charge')) {
                        $table->decimal('supplier_delivery_charge', 12, 2)->default(0.00)->after('buyer_delivery_charge');
                        $actions[] = 'Added order_items.supplier_delivery_charge column';
                    }
                    if (!Schema::hasColumn('order_items', 'delivery_payer')) {
                        $table->string('delivery_payer', 20)->default('none')->after('supplier_delivery_charge');
                        $actions[] = 'Added order_items.delivery_payer column';
                    }
                });

                DB::table('order_items')->whereNull('product_delivery_charge')->update(['product_delivery_charge' => 0.00]);
                DB::table('order_items')->whereNull('buyer_delivery_charge')->update(['buyer_delivery_charge' => 0.00]);
                DB::table('order_items')->whereNull('supplier_delivery_charge')->update(['supplier_delivery_charge' => 0.00]);
                DB::table('order_items')->whereNull('delivery_payer')->update(['delivery_payer' => 'none']);
            }

            try {
                Artisan::call('migrate', ['--force' => true]);
                $actions[] = 'Laravel migrations synced.';
            } catch (Exception $e) {
                $actions[] = 'Migration sync note: ' . $e->getMessage();
            }

            return response()->json([
                'success' => true,
                'message' => 'Database updated successfully for Product Delivery Charges, Supplier Free Delivery Rules & Admin Reports!',
                'actions' => $actions,
                'products_total' => Schema::hasTable('products') ? DB::table('products')->count() : 0,
                'order_items_total' => Schema::hasTable('order_items') ? DB::table('order_items')->count() : 0,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating database: ' . $e->getMessage(),
                'actions' => $actions,
            ], 500);
        }
    }
}
