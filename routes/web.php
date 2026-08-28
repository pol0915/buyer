<?php

use App\Http\Controllers\AdminSellerComplianceController;
use App\Http\Controllers\SellerComplianceMessageController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\SellerAdminChatController;
use App\Http\Controllers\SellerProductController;
use App\Models\SellerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SARI Website Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    /*
    |--------------------------------------------------------------------------
    | TEMPORARY ADMIN ACCOUNT
    |--------------------------------------------------------------------------
    */

    if (
        $request->email === 'admin@gmail.com' &&
        $request->password === 'admin123'
    ) {
        $request->session()->regenerate();

        $request->session()->put('is_admin', true);

        $request->session()->forget([
            'is_seller',
            'seller_account_id',
            'is_buyer',
            'buyer_email',
        ]);

        return redirect()->route('admin.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPORARY SELLER ACCOUNT
    |--------------------------------------------------------------------------
    */

    if (
        $request->email === 'seller@gmail.com' &&
        $request->password === 'seller123'
    ) {
        $seller = SellerAccount::firstOrCreate(
            [
                'email' => 'seller@gmail.com',
            ],
            [
                'store_name' => 'SARI Seller Store',
            ]
        );

        $seller->refreshSuspensionStatus();
        $seller->ensureRealtimeToken();

        $request->session()->regenerate();

        $request->session()->put('is_seller', true);
        $request->session()->put('seller_account_id', $seller->id);

        $request->session()->forget([
            'is_admin',
            'is_buyer',
            'buyer_email',
        ]);

        return redirect()->route('seller.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPORARY BUYER ACCOUNT
    |--------------------------------------------------------------------------
    */

    if (
        $request->email === 'buyer@gmail.com' &&
        $request->password === 'buyer123'
    ) {
        $request->session()->regenerate();

        $request->session()->put('is_buyer', true);
        $request->session()->put('buyer_email', 'buyer@gmail.com');

        $request->session()->forget([
            'is_admin',
            'is_seller',
            'seller_account_id',
        ]);

        return redirect()->route('buyer.home');
    }


    /*
    |--------------------------------------------------------------------------
    | INVALID LOGIN
    |--------------------------------------------------------------------------
    */

    return back()
        ->withErrors([
            'email' => 'Invalid email or password.',
        ])
        ->onlyInput('email');
})->name('login.submit');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.dashboard');
})->name('admin.dashboard');


Route::get('/admin/registrations', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.registrations');
})->name('admin.registrations');


Route::get('/admin/users', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.users');
})->name('admin.users');


/*
|--------------------------------------------------------------------------
| ADMIN — SELLER COMPLIANCE
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/seller-compliance',
    [AdminSellerComplianceController::class, 'index']
)->name('admin.seller-compliance');


Route::post(
    '/admin/seller-compliance/products/{product}/approve',
    [AdminSellerComplianceController::class, 'approve']
)->name('admin.compliance.products.approve');


Route::post(
    '/admin/seller-compliance/products/{product}/reject',
    [AdminSellerComplianceController::class, 'reject']
)->name('admin.compliance.products.reject');


Route::post(
    '/admin/seller-compliance/products/{product}/warn',
    [AdminSellerComplianceController::class, 'warn']
)->name('admin.compliance.products.warn');


Route::post(
    '/admin/seller-compliance/sellers/{seller}/suspend-30',
    [AdminSellerComplianceController::class, 'suspend30']
)->name('admin.compliance.sellers.suspend30');


Route::post(
    '/admin/seller-compliance/sellers/{seller}/unsuspend',
    [AdminSellerComplianceController::class, 'unsuspend']
)->name('admin.compliance.sellers.unsuspend');


Route::post(
    '/admin/seller-compliance/sellers/{seller}/reply',
    [AdminSellerComplianceController::class, 'reply']
)->name('admin.compliance.sellers.reply');


Route::get('/admin/complaints', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.complaints');
})->name('admin.complaints');


Route::get('/admin/commissions', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.commissions');
})->name('admin.commissions');


Route::get('/admin/reports', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.reports');
})->name('admin.reports');


Route::get('/admin/platform-settings', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.platform-settings');
})->name('admin.platform-settings');


Route::get('/admin/messages', [SellerAdminChatController::class, 'adminIndex'])
    ->name('admin.messages');

Route::post('/admin/messages/{seller}', [SellerAdminChatController::class, 'adminSend'])
    ->name('admin.messages.send');

Route::post('/admin/messages/{seller}/read', [SellerAdminChatController::class, 'adminRead'])
    ->name('admin.messages.read');


Route::get('/admin/account', function (Request $request) {
    if (!$request->session()->get('is_admin')) {
        return redirect()->route('login');
    }

    return view('admin.account');
})->name('admin.account');


Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget('is_admin');

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('admin.logout');


/*
|--------------------------------------------------------------------------
| SELLER ROUTES
|--------------------------------------------------------------------------
*/

Route::get(
    '/seller/dashboard',
    [SellerDashboardController::class, 'index']
)->name('seller.dashboard');


/*
|--------------------------------------------------------------------------
| SELLER PRODUCT MANAGEMENT
|--------------------------------------------------------------------------
|
| Important:
| - seller.products.archive opens the Archived Products page.
| - seller.products.archive-product archives ONE product.
| - seller.products.delete is a recoverable delete that sends the product
|   to Archived Products instead of permanently deleting compliance history.
|
*/

/*
| Add Product
*/
Route::post(
    '/seller/products',
    [SellerProductController::class, 'store']
)->name('seller.products.store');


/*
| Archived Products Page
| Keep this route above product parameter routes for clarity.
*/
Route::get(
    '/seller/products/archive',
    [SellerProductController::class, 'archived']
)->name('seller.products.archive');


/*
| Product Version Image
*/
Route::get(
    '/seller/product-versions/{version}/image',
    [SellerProductController::class, 'versionImage']
)->name('seller.products.version-image');


/*
| Current Product Image
*/
Route::get(
    '/seller/products/{product}/image',
    [SellerProductController::class, 'image']
)->name('seller.products.image');


/*
| Update / Edit Product
*/
Route::put(
    '/seller/products/{product}',
    [SellerProductController::class, 'update']
)->name('seller.products.update');


/*
| Archive One Product
*/
Route::post(
    '/seller/products/{product}/archive',
    [SellerProductController::class, 'archive']
)->name('seller.products.archive-product');


/*
| Recoverable Delete
*/
Route::post(
    '/seller/products/{product}/delete',
    [SellerProductController::class, 'destroy']
)->name('seller.products.delete');


/*
| Restore Archived / Deleted Product
*/
Route::post(
    '/seller/products/{product}/restore',
    [SellerProductController::class, 'restore']
)->name('seller.products.restore');


/*
|--------------------------------------------------------------------------
| SELLER COMPLIANCE MESSAGE
|--------------------------------------------------------------------------
*/

Route::post(
    '/seller/compliance/message',
    [SellerComplianceMessageController::class, 'store']
)->name('seller.compliance.message');


/*
|--------------------------------------------------------------------------
| SELLER ORDER / REPORT / MESSAGE / ACCOUNT PAGES
|--------------------------------------------------------------------------
*/

Route::get('/seller/orders', function (Request $request) {
    if (!$request->session()->get('is_seller')) {
        return redirect()->route('login');
    }

    return view('seller.orders');
})->name('seller.orders');


Route::get('/seller/reports', function (Request $request) {
    if (!$request->session()->get('is_seller')) {
        return redirect()->route('login');
    }

    return view('seller.reports');
})->name('seller.reports');


Route::get('/seller/messages', [SellerAdminChatController::class, 'sellerIndex'])
    ->name('seller.messages');

Route::post('/seller/messages', [SellerAdminChatController::class, 'sellerSend'])
    ->name('seller.messages.send');

Route::post('/seller/messages/read', [SellerAdminChatController::class, 'sellerRead'])
    ->name('seller.messages.read');


Route::get('/seller/account', function (Request $request) {
    if (!$request->session()->get('is_seller')) {
        return redirect()->route('login');
    }

    return view('seller.account');
})->name('seller.account');


/*
| Protected seller/admin chat attachment
*/
Route::get('/messages/attachments/{message}', [SellerAdminChatController::class, 'attachment'])
    ->name('chat.attachments.show');


Route::post('/seller/logout', function (Request $request) {
    $request->session()->forget([
        'is_seller',
        'seller_account_id',
    ]);

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('seller.logout');

/*
|--------------------------------------------------------------------------
| BUYER ROUTES
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| BUYER — TEMPORARY PRODUCT CATALOG
|--------------------------------------------------------------------------
|
| This is currently kept in routes.php because the buyer side is still
| using temporary/static product data.
|
| Later, this can be moved to a Product model + controller/database.
|
*/

$buyerProducts = [

    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 1
    |--------------------------------------------------------------------------
    */

    [
        'id' => 1,

        'name' =>
            'Wireless Earbuds Pro',

        'category' =>
            'Electronics',

        'price' =>
            1299,

        'old_price' =>
            1499,

        'rating' =>
            4.8,

        'sold' =>
            124,

        'stock' =>
            18,

        'image' =>
            'images/cat-electronics.jpg',

        'badge' =>
            'Best Seller',

        'description' =>
            'Compact wireless earbuds with a charging case, clear audio, and everyday battery performance.',

        'variations' => [
            'Black',
            'White',
            'Beige',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 2
    |--------------------------------------------------------------------------
    */

    [
        'id' => 2,

        'name' =>
            'Canvas Everyday Tote',

        'category' =>
            'Fashion',

        'price' =>
            649,

        'old_price' =>
            799,

        'rating' =>
            4.7,

        'sold' =>
            98,

        'stock' =>
            26,

        'image' =>
            'images/cat-fashion.jpg',

        'badge' =>
            'Popular',

        'description' =>
            'A lightweight everyday tote designed for school, errands, and casual trips.',

        'variations' => [
            'Natural',
            'Black',
            'Olive',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 3
    |--------------------------------------------------------------------------
    */

    [
        'id' => 3,

        'name' =>
            'Daily Glow Skincare Set',

        'category' =>
            'Beauty',

        'price' =>
            899,

        'old_price' =>
            1099,

        'rating' =>
            4.9,

        'sold' =>
            167,

        'stock' =>
            12,

        'image' =>
            'images/cat-beauty.jpg',

        'badge' =>
            'Top Rated',

        'description' =>
            'A simple skincare set for an easy everyday routine.',

        'variations' => [
            'Original',
            'Sensitive',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 4
    |--------------------------------------------------------------------------
    */

    [
        'id' => 4,

        'name' =>
            'Home Storage Basket',

        'category' =>
            'Home',

        'price' =>
            459,

        'old_price' =>
            null,

        'rating' =>
            4.6,

        'sold' =>
            72,

        'stock' =>
            31,

        'image' =>
            'images/cat-home.jpg',

        'badge' =>
            null,

        'description' =>
            'Neutral-toned storage basket for bedrooms, living spaces, and everyday organization.',

        'variations' => [
            'Small',
            'Medium',
            'Large',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 5
    |--------------------------------------------------------------------------
    */

    [
        'id' => 5,

        'name' =>
            'Crunchy Snack Bundle',

        'category' =>
            'Food',

        'price' =>
            399,

        'old_price' =>
            469,

        'rating' =>
            4.8,

        'sold' =>
            215,

        'stock' =>
            40,

        'image' =>
            'images/cat-food.jpg',

        'badge' =>
            'Value Pack',

        'description' =>
            'A mixed snack bundle for sharing, study sessions, or quick bites.',

        'variations' => [
            'Classic',
            'Spicy',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 6
    |--------------------------------------------------------------------------
    */

    [
        'id' => 6,

        'name' =>
            'Active Sports Bottle',

        'category' =>
            'Sports',

        'price' =>
            529,

        'old_price' =>
            649,

        'rating' =>
            4.5,

        'sold' =>
            61,

        'stock' =>
            22,

        'image' =>
            'images/cat-sports.jpg',

        'badge' =>
            null,

        'description' =>
            'Reusable sports bottle with a practical grip and everyday carry size.',

        'variations' => [
            '500ml',
            '750ml',
            '1L',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 7
    |--------------------------------------------------------------------------
    */

    [
        'id' => 7,

        'name' =>
            'Minimal Desk Essentials',

        'category' =>
            'Lifestyle',

        'price' =>
            749,

        'old_price' =>
            899,

        'rating' =>
            4.7,

        'sold' =>
            84,

        'stock' =>
            15,

        'image' =>
            'images/cat-lifestyle.jpg',

        'badge' =>
            'Trending',

        'description' =>
            'A clean set of practical desk accessories for study and everyday work.',

        'variations' => [
            'Sand',
            'Charcoal',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | EXISTING PRODUCT 8
    |--------------------------------------------------------------------------
    */

    [
        'id' => 8,

        'name' =>
            'Everyday Accessories Set',

        'category' =>
            'Accessories',

        'price' =>
            579,

        'old_price' =>
            null,

        'rating' =>
            4.6,

        'sold' =>
            49,

        'stock' =>
            20,

        'image' =>
            'images/cat-accessories.jpg',

        'badge' =>
            null,

        'description' =>
            'Simple accessories selected for everyday outfits and casual styling.',

        'variations' => [
            'Gold',
            'Silver',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | HUILISHI PRODUCT 9 — PLAID POLO
    |--------------------------------------------------------------------------
    */

    [
        'id' => 9,

        'shop_slug' =>
            'huilishi',

        'shop_name' =>
            'HUILISHI FASHION',

        'shop_username' =>
            'huilishi10',

        'name' =>
            'Huilishi Box Fit Polo for Men — Plaid Cotton Short Sleeve',

        'short_name' =>
            'Box Fit Plaid Polo',

        'category' =>
            "Men's Shirts",

        'price' =>
            249,

        'old_price' =>
            390,

        'discount' =>
            36,

        'rating' =>
            4.8,

        'sold' =>
            128,

        'stock' =>
            35,

        'image' =>
            'images/huilishi/plaid polo/main (black).png',

        'badge' =>
            'Preferred',

        'description' =>
            'A relaxed box-fit polo made for casual everyday styling. Lightweight cotton fabric with a Korean-inspired silhouette.',

        'variations' => [
            'Black',
            'Blue',
            'Brown',
        ],

        'sizes' => [
            'M',
            'L',
            'XL',
        ],

        'variant_images' => [

            'Black' =>
                'images/huilishi/plaid polo/main (black).png',

            'Blue' =>
                'images/huilishi/plaid polo/blue.png',

            'Brown' =>
                'images/huilishi/plaid polo/brown.png',

        ],

        'specifications' => [

            'Category' =>
                "Men's Apparel > Tops > Dress & Casual Shirt",

            'Brand' =>
                'Huilishi',

            'Material' =>
                'Cotton',

            'Pattern' =>
                'Checkered / Plaid',

            'Style' =>
                'Korean',

            'Country of Origin' =>
                'China',

            'Sleeve Length' =>
                'Short Sleeves',

            'Occasion' =>
                'Casual',

            'Top Fit Type' =>
                'Loose',

            'Neckline' =>
                'Collar',

            'Plus Size' =>
                'Yes',

            'Season' =>
                'Summer',

            'Top Length' =>
                'Short',

            'Ships From' =>
                'Muntinlupa City, Metro Manila',

        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | HUILISHI PRODUCT 10 — RETRO POLO
    |--------------------------------------------------------------------------
    */

    [
        'id' => 10,

        'shop_slug' =>
            'huilishi',

        'shop_name' =>
            'HUILISHI FASHION',

        'shop_username' =>
            'huilishi10',

        'name' =>
            'Huilishi Box Fit Retro Polo for Men — Cotton Short Sleeve',

        'short_name' =>
            'Retro Polo',

        'category' =>
            "Men's Shirts",

        'price' =>
            280,

        'old_price' =>
            500,

        'discount' =>
            44,

        'rating' =>
            4.7,

        'sold' =>
            91,

        'stock' =>
            27,

        'image' =>
            'images/huilishi/retro polo/main-brown.png',

        'badge' =>
            'Preferred',

        'description' =>
            'A relaxed retro-inspired polo with a soft cotton feel and easy everyday fit.',

        'variations' => [
            'Brown',
            'Pink',
            'Green',
        ],

        'sizes' => [
            'M',
            'L',
            'XL',
        ],

        'variant_images' => [

            'Brown' =>
                'images/huilishi/retro polo/main-brown.png',

            'Pink' =>
                'images/huilishi/retro polo/pink.png',

            'Green' =>
                'images/huilishi/retro polo/green.png',

        ],

        'specifications' => [

            'Category' =>
                "Men's Apparel > Tops > Polo Shirt",

            'Brand' =>
                'Huilishi',

            'Material' =>
                'Cotton',

            'Pattern' =>
                'Plain / Retro',

            'Style' =>
                'Korean',

            'Country of Origin' =>
                'China',

            'Sleeve Length' =>
                'Short Sleeves',

            'Occasion' =>
                'Casual',

            'Top Fit Type' =>
                'Loose',

            'Neckline' =>
                'Collar',

            'Plus Size' =>
                'Yes',

            'Season' =>
                'Summer',

            'Top Length' =>
                'Short',

            'Ships From' =>
                'Muntinlupa City, Metro Manila',

        ],

    ],

];


/*
|--------------------------------------------------------------------------
| BUYER — HOME
|--------------------------------------------------------------------------
*/

Route::get('/buyer/home', function (Request $request) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view('buyer.home');

})->name('buyer.home');


/*
|--------------------------------------------------------------------------
| BUYER — PRODUCTS / MAIN SHOPPING PAGE
|--------------------------------------------------------------------------
|
| Search flow:
|
| /buyer/products
| /buyer/products?search=huilishi
|
| Searching does NOT directly open the Huilishi store.
| It first opens the normal marketplace results page.
|
*/

Route::get('/buyer/products', function (
    Request $request
) use ($buyerProducts) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH QUERY
    |--------------------------------------------------------------------------
    */

    $searchQuery =
        trim(
            (string) $request->query(
                'search',
                ''
            )
        );


    /*
    |--------------------------------------------------------------------------
    | SHOP RESULTS
    |--------------------------------------------------------------------------
    */

    $shopResults = [];


    if (
        $searchQuery !== ''
        &&
        str_contains(
            strtolower(
                $searchQuery
            ),
            'huilishi'
        )
    ) {

        $shopResults = [

            [
                'slug' =>
                    'huilishi',

                'name' =>
                    'HUILISHI FASHION',

                'store_name' =>
                    'Huilishi store',

                'username' =>
                    'huilishi10',

                'logo' =>
                    'images/huilishi/huilishi-logo.png',

                'badge' =>
                    'Preferred',

                'products_count' =>
                    327,

                'rating' =>
                    4.8,

                'rating_count' =>
                    '1M',

                'followers' =>
                    '465.1K',

                'following' =>
                    '2.9K',

                'response_rate' =>
                    '89%',

                'response_time' =>
                    'within hours',

                'joined' =>
                    '8 years ago',

            ],

        ];

    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCT RESULTS
    |--------------------------------------------------------------------------
    |
    | We pass all existing products, including Huilishi 9 and 10.
    | The products.blade.php can then filter/search them.
    |
    */

    return view(
        'buyer.products',
        [

            'products' =>
                $buyerProducts,

            'searchQuery' =>
                $searchQuery,

            'shopResults' =>
                $shopResults,

        ]
    );

})->name('buyer.products');


/*
|--------------------------------------------------------------------------
| BUYER — SHOP / STORE PAGE
|--------------------------------------------------------------------------
|
| Example:
| /buyer/shop/huilishi
|
*/

Route::get('/buyer/shop/{shop}', function (
    Request $request,
    $shop
) use ($buyerProducts) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }


    /*
    |--------------------------------------------------------------------------
    | SHOP DATA
    |--------------------------------------------------------------------------
    */

    $shops = [

        'huilishi' => [

            'slug' =>
                'huilishi',

            'name' =>
                'HUILISHI FASHION',

            'store_name' =>
                'Huilishi store',

            'username' =>
                'huilishi10',

            'logo' =>
                'images/huilishi/huilishi-logo.png',

            'badge' =>
                'Preferred',

            'rating' =>
                4.8,

            'rating_count' =>
                '1M',

            'products_count' =>
                327,

            'followers' =>
                '465.1K',

            'following' =>
                '2.9K',

            'response_rate' =>
                '89%',

            'response_time' =>
                'within hours',

            'joined' =>
                '8 years ago',

            'categories' => [

                'All Products',

                "Men's Shirts",

                'Polos',

            ],

        ],

    ];


    /*
    |--------------------------------------------------------------------------
    | INVALID SHOP
    |--------------------------------------------------------------------------
    */

    if (
        !isset(
            $shops[$shop]
        )
    ) {

        abort(404);

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER PRODUCTS FOR THIS SHOP
    |--------------------------------------------------------------------------
    */

    $shopProducts =
        collect(
            $buyerProducts
        )
        ->filter(
            function (
                $product
            ) use (
                $shop
            ) {

                return (
                    isset(
                        $product['shop_slug']
                    )
                    &&
                    $product['shop_slug'] ===
                    $shop
                );

            }
        )
        ->values()
        ->all();


    /*
    |--------------------------------------------------------------------------
    | SHOP VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'buyer.shop',
        [

            'shop' =>
                $shops[$shop],

            'products' =>
                $shopProducts,

        ]
    );

})->name('buyer.shop');


/*
|--------------------------------------------------------------------------
| BUYER — PRODUCT DETAILS
|--------------------------------------------------------------------------
|
| Examples:
|
| /buyer/products/1
| /buyer/products/9
| /buyer/products/10
|
*/

Route::get(
    '/buyer/products/{product}',
    function (
        Request $request,
        $product
    ) use (
        $buyerProducts
    ) {

        if (!$request->session()->get('is_buyer')) {
            return redirect()->route('login');
        }


        /*
        |--------------------------------------------------------------------------
        | FIND PRODUCT
        |--------------------------------------------------------------------------
        */

        $selectedProduct =
            collect(
                $buyerProducts
            )->firstWhere(
                'id',
                (int) $product
            );


        /*
        |--------------------------------------------------------------------------
        | PRODUCT NOT FOUND
        |--------------------------------------------------------------------------
        */

        if (
            !$selectedProduct
        ) {

            abort(404);

        }


        /*
        |--------------------------------------------------------------------------
        | PRODUCT DETAILS
        |--------------------------------------------------------------------------
        */

        return view(
            'buyer.product-details',
            [

                'product' =>
                    $selectedProduct,

                'products' =>
                    $buyerProducts,

            ]
        );

    }
)->name('buyer.product.details');


/*
|--------------------------------------------------------------------------
| BUYER — CART
|--------------------------------------------------------------------------
*/

Route::get('/buyer/cart', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.cart'
    );

})->name('buyer.cart');


/*
|--------------------------------------------------------------------------
| BUYER — CHECKOUT
|--------------------------------------------------------------------------
*/

Route::get('/buyer/checkout', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.checkout'
    );

})->name('buyer.checkout');


/*
|--------------------------------------------------------------------------
| BUYER — ORDERS
|--------------------------------------------------------------------------
*/

Route::get('/buyer/orders', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.orders'
    );

})->name('buyer.orders');


/*
|--------------------------------------------------------------------------
| BUYER — MESSAGES
|--------------------------------------------------------------------------
*/

Route::get('/buyer/messages', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.messages'
    );

})->name('buyer.messages');


/*
|--------------------------------------------------------------------------
| BUYER — ACCOUNT
|--------------------------------------------------------------------------
*/

Route::get('/buyer/account', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.account'
    );

})->name('buyer.account');


/*
|--------------------------------------------------------------------------
| BUYER — LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/buyer/logout', function (
    Request $request
) {

    $request->session()->forget([
        'is_buyer',
        'buyer_email',
    ]);

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route(
        'login'
    );

})->name('buyer.logout');


/*
|--------------------------------------------------------------------------
| BUYER — REWARDS / VOUCHERS
|--------------------------------------------------------------------------
*/

Route::get('/buyer/rewards', function (
    Request $request
) {

    if (!$request->session()->get('is_buyer')) {
        return redirect()->route('login');
    }

    return view(
        'buyer.rewards'
    );

})->name('buyer.rewards');