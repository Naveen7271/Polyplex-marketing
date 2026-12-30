<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminBrandCompatibilityController;
use App\Http\Controllers\Admin\AdminBrandController;
use App\Http\Controllers\Admin\AdminBrandFeatureController;
use App\Http\Controllers\Admin\AdminBrandProductCategoryController;
use App\Http\Controllers\Admin\AdminBrandProductController;
use App\Http\Controllers\Admin\AdminCareerController;
use App\Http\Controllers\Admin\AdminContactEnquiryController;
use App\Http\Controllers\Admin\AdminContactInfoController;
use App\Http\Controllers\Admin\AdminGalleryVideoController;
use App\Http\Controllers\Admin\AdminHeroMediaController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminProductApplicationCategoryController;
use App\Http\Controllers\Admin\AdminProductApplicationCategoryItemController;
use App\Http\Controllers\Admin\AdminProductBenefitController;
use App\Http\Controllers\Admin\AdminProductBrandController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminProductTechnologyController;
use App\Http\Controllers\Admin\AdminSupportPageController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\SearchController;
use App\Http\Requests\StoreContactEnquiryRequest;
use App\Models\Brand;
use App\Models\ContactEnquiry;
use App\Models\Product;
use App\Models\SupportPage;
use App\Support\BlogData;
use App\Support\NewsData;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// ─── Admin Routes ────────────────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->group(function () {

    // Auth (no middleware)
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminProductController::class, 'dashboard'])->name('dashboard');

        // Products CRUD
        Route::resource('products', AdminProductController::class)->except(['show']);

        // Brands CRUD
        Route::resource('brands', AdminBrandController::class)->except(['show']);

        // Blogs CRUD
        Route::resource('blogs', AdminBlogController::class)->except(['show']);

        // News & Events CRUD & Featured News selection
        Route::put('news/featured', [AdminNewsController::class, 'updateFeatured'])->name('news.featured.update');
        Route::resource('news', AdminNewsController::class)
            ->except(['show'])
            ->parameters(['news' => 'newsEvent']);

        // Careers CRUD & HR Email settings
        Route::put('careers/hr-email', [AdminCareerController::class, 'updateHrEmail'])->name('careers.hr-email.update');
        Route::resource('careers', AdminCareerController::class)
            ->except(['show'])
            ->parameters(['careers' => 'careerJob']);

        // Contact Enquiries
        Route::prefix('enquiries')->name('enquiries.')->group(function () {
            Route::get('/', [AdminContactEnquiryController::class, 'index'])->name('index');
            Route::get('{enquiry}', [AdminContactEnquiryController::class, 'show'])->name('show');
            Route::patch('{enquiry}/toggle-read', [AdminContactEnquiryController::class, 'toggleRead'])->name('toggle-read');
            Route::delete('{enquiry}', [AdminContactEnquiryController::class, 'destroy'])->name('destroy');
        });

        // Announcement Bar Settings
        Route::get('announcement', [AdminAnnouncementController::class, 'edit'])->name('announcement.edit');
        Route::put('announcement', [AdminAnnouncementController::class, 'update'])->name('announcement.update');

        // Contact Page Information Settings
        Route::get('contact-info', [AdminContactInfoController::class, 'edit'])->name('contact-info.edit');
        Route::put('contact-info', [AdminContactInfoController::class, 'update'])->name('contact-info.update');

        // Testimonials CRUD & Section Headings
        Route::put('testimonials/headers', [AdminTestimonialController::class, 'updateHeaders'])->name('testimonials.headers.update');
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

        // Business Support Pages CRUD
        Route::resource('support-pages', AdminSupportPageController::class)->except(['show']);

        // Video Gallery CRUD (YouTube videos shown on /blog Gallery tab)
        Route::resource('gallery', AdminGalleryVideoController::class)
            ->except(['show'])
            ->parameters(['gallery' => 'galleryVideo']);

        // Home & Product Page Hero Media CMS
        Route::get('hero-media', [AdminHeroMediaController::class, 'edit'])->name('hero-media.edit');
        Route::put('hero-media/{page}', [AdminHeroMediaController::class, 'update'])->name('hero-media.update');

        // Applications CRUD (Diverse Applications)
        Route::resource('applications', AdminApplicationController::class)->except(['show']);

        // Brand Features (nested)
        Route::prefix('brands/{brand}/features')->name('brands.features.')->group(function () {
            Route::post('/', [AdminBrandFeatureController::class, 'store'])->name('store');
            Route::put('{feature}', [AdminBrandFeatureController::class, 'update'])->name('update');
            Route::delete('{feature}', [AdminBrandFeatureController::class, 'destroy'])->name('destroy');
        });

        // Brand Compatibilities (nested)
        Route::prefix('brands/{brand}/compatibilities')->name('brands.compatibilities.')->group(function () {
            Route::post('/', [AdminBrandCompatibilityController::class, 'store'])->name('store');
            Route::put('{compatibility}', [AdminBrandCompatibilityController::class, 'update'])->name('update');
            Route::delete('{compatibility}', [AdminBrandCompatibilityController::class, 'destroy'])->name('destroy');
        });

        // Brand Product Catalog Categories & Products (nested)
        Route::prefix('brands/{brand}/product-categories')->name('brands.product-categories.')->group(function () {
            Route::post('/', [AdminBrandProductCategoryController::class, 'store'])->name('store');
            Route::put('{category}', [AdminBrandProductCategoryController::class, 'update'])->name('update');
            Route::delete('{category}', [AdminBrandProductCategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('brands/{brand}/brand-products')->name('brands.products.')->group(function () {
            Route::post('/', [AdminBrandProductController::class, 'store'])->name('store');
            Route::put('{brandProduct}', [AdminBrandProductController::class, 'update'])->name('update');
            Route::delete('{brandProduct}', [AdminBrandProductController::class, 'destroy'])->name('destroy');
        });

        // Product Brands (attach / detach / create)
        Route::prefix('products/{product}/brands')->name('products.brands.')->group(function () {
            Route::post('/', [AdminProductBrandController::class, 'attach'])->name('attach');
            Route::delete('{brand}', [AdminProductBrandController::class, 'detach'])->name('detach');
            Route::post('create', [AdminProductBrandController::class, 'storeAndAttach'])->name('store');
        });

        // Product Applications (nested)
        Route::prefix('products/{product}/applications')->name('products.applications.')->group(function () {
            Route::get('create', [AdminApplicationController::class, 'create'])->name('create');
            Route::post('/', [AdminApplicationController::class, 'store'])->name('store');
            Route::get('{application}/edit', [AdminApplicationController::class, 'edit'])->name('edit');
            Route::put('{application}', [AdminApplicationController::class, 'update'])->name('update');
            Route::delete('{application}', [AdminApplicationController::class, 'destroy'])->name('destroy');
        });

        // Product Key Benefits (nested)
        Route::prefix('products/{product}/benefits')->name('products.benefits.')->group(function () {
            Route::post('/', [AdminProductBenefitController::class, 'store'])->name('store');
            Route::put('{benefit}', [AdminProductBenefitController::class, 'update'])->name('update');
            Route::delete('{benefit}', [AdminProductBenefitController::class, 'destroy'])->name('destroy');
        });

        // Product Compatible Technologies (nested)
        Route::prefix('products/{product}/technologies')->name('products.technologies.')->group(function () {
            Route::post('/', [AdminProductTechnologyController::class, 'store'])->name('store');
            Route::delete('{technology}', [AdminProductTechnologyController::class, 'destroy'])->name('destroy');
        });

        // Product Application Categories & Items (nested)
        Route::prefix('products/{product}/application-categories')->name('products.application-categories.')->group(function () {
            Route::post('/', [AdminProductApplicationCategoryController::class, 'store'])->name('store');
            Route::put('{category}', [AdminProductApplicationCategoryController::class, 'update'])->name('update');
            Route::delete('{category}', [AdminProductApplicationCategoryController::class, 'destroy'])->name('destroy');

            Route::prefix('{category}/items')->name('items.')->group(function () {
                Route::post('/', [AdminProductApplicationCategoryItemController::class, 'store'])->name('store');
                Route::put('{item}', [AdminProductApplicationCategoryItemController::class, 'update'])->name('update');
                Route::delete('{item}', [AdminProductApplicationCategoryItemController::class, 'destroy'])->name('destroy');
            });
        });
    });
});

// ─── Public Routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
});

Route::get('/search', SearchController::class)->name('search');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/about-us', function () {
    return redirect()->route('about');
});

Route::get('/testimonials', function () {
    return view('testimonials');
})->name('testimonials');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/product', function () {
    return redirect()->route('products');
});

Route::get('/industries', function () {
    return view('industries');
})->name('industries');

Route::get('/industry', function () {
    return redirect()->route('industries');
});

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/contact-us', function () {
    return redirect()->route('contact');
});

Route::get('/careers', function () {
    return view('careers');
})->name('careers');

Route::get('/career', function () {
    return redirect()->route('careers');
});

Route::get('/blog', function () {
    return view('blog');
})->name('blog');

Route::get('/blogs', function () {
    return redirect()->route('blog');
});

Route::get('/blog-and-news', function () {
    return redirect()->route('blog');
});

Route::get('/news', function () {
    return redirect()->route('blog', ['tab' => 'news']);
})->name('news');

Route::get('/news/{slug}', function (string $slug) {
    $article = NewsData::find($slug);

    if (! $article) {
        abort(404);
    }

    return view('news.show', [
        'slug' => $article['slug'] ?? $slug,
        'article' => $article,
    ]);
})->name('news.show');

Route::get('/blog/{slug}', function (string $slug) {
    $post = BlogData::find($slug);

    if (! $post) {
        abort(404);
    }

    return view('blog.show', [
        'slug' => $post['slug'] ?? $slug,
        'post' => $post,
    ]);
})->name('blog.show');

Route::get('/blogs/{slug}', function (string $slug) {
    return redirect()->route('blog.show', ['slug' => $slug]);
});

Route::post('/contact', function (StoreContactEnquiryRequest $request) {
    $validated = $request->validated();

    ContactEnquiry::create([
        'name' => $validated['name'],
        'company' => $validated['company'] ?? null,
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'city' => $validated['city'],
        'state' => $validated['state'],
        'country' => $validated['country'],
        'nature_of_enquiry' => $validated['nature_of_enquiry'],
        'product_category' => $validated['product_category'] ?? null,
        'printing_technology' => $validated['printing_technology'] ?? null,
        'application_requirement' => $validated['application_requirement'],
        'message' => $validated['message'] ?? null,
        'privacy_agreed' => true,
    ]);

    return back()->with('success', 'Thank you for reaching out! Your message has been sent successfully. Our team will get back to you shortly.');
})->middleware('throttle:10,1')->name('contact.submit');

Route::get('/privacy-and-transparency', function () {
    return view('privacy-and-transparency');
})->name('privacy-transparency');

Route::get('/privacy-transparency', function () {
    return redirect()->route('privacy-transparency');
});

Route::get('/privacy-and-terms-of-use', function () {
    return redirect()->route('privacy-transparency');
});

Route::get('/support/{slug}', function (string $slug) {
    $supportPage = null;

    try {
        if (Schema::hasTable('support_pages')) {
            $supportPage = SupportPage::query()
                ->where('slug', $slug)
                ->where('is_published', true)
                ->first();
        }
    } catch (Throwable) {
        $supportPage = null;
    }

    abort_if(! $supportPage, 404);

    return view('support-pages.show', compact('supportPage'));
})->where('slug', '[A-Za-z0-9\-_]+')->name('support-pages.show');

Route::get('/products/{slug}', function (string $slug) {
    $brandSlugs = [
        'novajet',
        'novalife',
        'saraprint',
        'novacad',
        'novadom',
        'novasharp',
        'novasign',
        'novastick',
        'polijet',
        'posijet',
        'novatrace',
    ];

    $normalizedSlug = strtolower($slug);

    if ($normalizedSlug === 'novacard') {
        return redirect()->route('products.novacad');
    }

    $isBrand = in_array($normalizedSlug, $brandSlugs, true);

    if (! $isBrand) {
        try {
            $isBrand = Schema::hasTable('brands')
                && Brand::where('slug', $normalizedSlug)->exists();
        } catch (Throwable) {
            $isBrand = false;
        }
    }

    if ($isBrand) {
        return view('products.brand', ['slug' => $normalizedSlug]);
    }

    return view('products.show', ['slug' => $slug]);
})->name('products.show');

Route::get('/product/{slug}', function (string $slug) {
    return redirect()->route('products.show', ['slug' => $slug]);
});

// Direct alias routes for internal product pages
Route::get('/non-tear-media', function () {
    return view('products.show', ['slug' => 'non-tear-media']);
})->name('products.non-tear-media');

Route::get('/gloss-art-paper-media', function () {
    return view('products.show', ['slug' => 'gloss-art-paper-media']);
})->name('products.gloss-art-paper-media');

Route::get('/gloss-art-paper', function () {
    return redirect()->route('products.gloss-art-paper-media');
});

Route::get('/inkjet-photo-media', function () {
    return view('products.show', ['slug' => 'inkjet-photo-media']);
})->name('products.inkjet-photo-media');

Route::get('/inkjet-photo', function () {
    return redirect()->route('products.inkjet-photo-media');
});

Route::get('/digital-labels', function () {
    return view('products.show', ['slug' => 'digital-labels']);
})->name('products.digital-labels');

Route::get('/multi-purpose-labels', function () {
    return view('products.show', ['slug' => 'multi-purpose-labels']);
})->name('products.multi-purpose-labels');

Route::get('/multi-purpose-label', function () {
    return redirect()->route('products.multi-purpose-labels');
});

Route::get('/digital-wide-format-media', function () {
    return view('products.show', ['slug' => 'digital-wide-format-media']);
})->name('products.digital-wide-format-media');

Route::get('/digital-wide-format', function () {
    return redirect()->route('products.digital-wide-format-media');
});

Route::get('/reprographic-media', function () {
    return view('products.show', ['slug' => 'reprographic-media']);
})->name('products.reprographic-media');

Route::get('/reprographic', function () {
    return redirect()->route('products.reprographic-media');
});

Route::get('/polyester-offset-plates', function () {
    return view('products.show', ['slug' => 'polyester-offset-plates']);
})->name('products.polyester-offset-plates');

Route::get('/polyester-offset', function () {
    return redirect()->route('products.polyester-offset-plates');
});

Route::get('/laser-and-inkjet-positive-films', function () {
    return view('products.show', ['slug' => 'laser-and-inkjet-positive-films']);
})->name('products.laser-and-inkjet-positive-films');

Route::get('/laser-inkjet-positive-films', function () {
    return redirect()->route('products.laser-and-inkjet-positive-films');
});

// Direct alias routes for brand and product items
Route::get('/novajet', function () {
    return view('products.brand', ['slug' => 'novajet']);
})->name('products.novajet');

Route::get('/novalife', function () {
    return view('products.brand', ['slug' => 'novalife']);
})->name('products.novalife');

Route::get('/saraprint', function () {
    return view('products.brand', ['slug' => 'saraprint']);
})->name('products.saraprint');

Route::get('/novacad', function () {
    return view('products.brand', ['slug' => 'novacad']);
})->name('products.novacad');

Route::get('/novacard', function () {
    return redirect()->route('products.novacad');
});

Route::get('/novadom', function () {
    return view('products.brand', ['slug' => 'novadom']);
})->name('products.novadom');

Route::get('/novasharp', function () {
    return view('products.brand', ['slug' => 'novasharp']);
})->name('products.novasharp');

Route::get('/novasign', function () {
    return view('products.brand', ['slug' => 'novasign']);
})->name('products.novasign');

Route::get('/novastick', function () {
    return view('products.brand', ['slug' => 'novastick']);
})->name('products.novastick');

Route::get('/polijet', function () {
    return view('products.brand', ['slug' => 'polijet']);
})->name('products.polijet');

Route::get('/posijet', function () {
    return view('products.brand', ['slug' => 'posijet']);
})->name('products.posijet');

Route::get('/novatrace', function () {
    return view('products.brand', ['slug' => 'novatrace']);
})->name('products.novatrace');

// Dynamic fallback route for brands and products created in the admin panel
Route::get('/{slug}', function (string $slug) {
    $normalizedSlug = strtolower($slug);

    try {
        if (Schema::hasTable('brands') && Brand::where('slug', $normalizedSlug)->exists()) {
            return view('products.brand', ['slug' => $normalizedSlug]);
        }

        if (Schema::hasTable('products') && Product::where('slug', $normalizedSlug)->exists()) {
            return view('products.show', ['slug' => $normalizedSlug]);
        }
    } catch (Throwable) {
        // Fall through to 404 when database is unavailable
    }

    abort(404);
})->where('slug', '[A-Za-z0-9\-_]+')->name('brands.show');
