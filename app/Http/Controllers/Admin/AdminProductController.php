<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Models\Brand;
use App\Models\CareerJob;
use App\Models\ContactEnquiry;
use App\Models\GalleryVideo;
use App\Models\NewsEvent;
use App\Models\Product;
use App\Models\ProductApplication;
use App\Models\ProductApplicationCategory;
use App\Models\ProductTechnology;
use App\Models\SiteSetting;
use App\Models\SupportPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminProductController
{
    /**
     * Display admin dashboard with product listing.
     */
    public function dashboard(): View
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalApplications = ProductApplication::count();
        $totalBrands = Brand::count();
        $totalBlogs = Blog::count();
        $totalNewsEvents = NewsEvent::count();
        $totalCareerJobs = CareerJob::count();
        $totalEnquiries = ContactEnquiry::count();
        $unreadEnquiries = ContactEnquiry::where('is_read', false)->count();
        $totalSupportPages = SupportPage::count();
        $totalGalleryVideos = GalleryVideo::count();
        $announcement = SiteSetting::announcement();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'totalApplications',
            'totalBrands',
            'totalBlogs',
            'totalNewsEvents',
            'totalCareerJobs',
            'totalEnquiries',
            'unreadEnquiries',
            'totalSupportPages',
            'totalGalleryVideos',
            'announcement'
        ));
    }

    /**
     * Display a listing of products.
     */
    public function index(): View
    {
        $products = Product::withCount(['applications', 'brands'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = $this->getProductCategories();
        $allBrands = Brand::orderBy('name')->get();
        $presetApplicationCategories = ProductApplicationCategory::getPresets();
        $presetCategoryItems = ProductApplicationCategory::getItemPresets();
        $presetTechnologies = ProductTechnology::getPresets();

        return view('admin.products.create', compact(
            'categories',
            'allBrands',
            'presetApplicationCategories',
            'presetCategoryItems',
            'presetTechnologies'
        ));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'category' => ['nullable', 'string', 'max:255'],
            'badge_heading' => ['nullable', 'string', 'max:500'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'banner_image' => ['nullable', 'string', 'max:500'],
            'banner_image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'brochure_url' => ['nullable', 'string', 'max:500'],
            'brochure_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'benefits_overline' => ['nullable', 'string', 'max:120'],
            'benefits_title' => ['nullable', 'string', 'max:255'],
            'benefits_description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'brand_ids' => ['nullable', 'array'],
            'brand_ids.*' => ['exists:brands,id'],
            'benefits' => ['nullable', 'array'],
            'benefits.*' => ['nullable', 'string'],
            'benefit_titles' => ['nullable', 'array'],
            'benefit_titles.*' => ['nullable', 'string', 'max:255'],
            'technologies' => ['nullable', 'array'],
            'technologies.*.title' => ['nullable', 'string', 'max:255'],
            'technologies.*.description' => ['nullable', 'string'],
            'technologies.*.image' => ['nullable', 'string', 'max:500'],
            'technologies.*.image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'application_categories' => ['nullable', 'array'],
            'application_categories.*.title' => ['nullable', 'string', 'max:255'],
            'application_categories.*.has_carousel' => ['nullable', 'boolean'],
            'application_categories.*.items' => ['nullable', 'array'],
            'application_categories.*.items.*.title' => ['nullable', 'string', 'max:255'],
            'application_categories.*.items.*.image' => ['nullable', 'string', 'max:500'],
            'application_categories.*.items.*.image_file' => ['nullable', 'file', 'image', 'max:6144'],
        ]);

        $validated['slug'] = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['category'] = ! empty($validated['category']) ? $validated['category'] : $validated['name'];
        $validated['is_active'] = $request->boolean('is_active', true);

        // Handle file uploads
        if ($request->hasFile('banner_image_file')) {
            $path = $request->file('banner_image_file')->store('products/banners', 'public');
            $validated['banner_image'] = 'storage/'.$path;
        }

        if ($request->hasFile('brochure_file')) {
            $path = $request->file('brochure_file')->store('brochures', 'public');
            $validated['brochure_url'] = 'storage/'.$path;
        }

        unset(
            $validated['banner_image_file'],
            $validated['brochure_file'],
            $validated['benefits'],
            $validated['benefit_titles'],
            $validated['technologies'],
            $validated['application_categories']
        );

        $product = Product::create($validated);

        // Attach selected brands
        if (! empty($validated['brand_ids'])) {
            $product->brands()->sync($validated['brand_ids']);
        }

        // Create initial key benefits
        $benefitOrder = 1;
        $benefitTitles = $request->input('benefit_titles', []);
        foreach ($request->input('benefits', []) as $idx => $benefitContent) {
            $trimmed = trim((string) $benefitContent);
            $trimmedTitle = trim((string) ($benefitTitles[$idx] ?? ''));
            if ($trimmed !== '' || $trimmedTitle !== '') {
                $product->benefits()->create([
                    'title' => $trimmedTitle !== '' ? $trimmedTitle : null,
                    'content' => $trimmed,
                    'sort_order' => $benefitOrder++,
                ]);
            }
        }

        // Create initial compatible technologies
        $techOrder = 1;
        foreach ($request->input('technologies', []) as $techIdx => $techInput) {
            $title = trim((string) ($techInput['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $image = trim((string) ($techInput['image'] ?? '')) ?: null;
            if ($request->hasFile("technologies.{$techIdx}.image_file")) {
                $path = $request->file("technologies.{$techIdx}.image_file")->store('products/technologies', 'public');
                $image = 'storage/'.$path;
            }

            $product->technologies()->create([
                'title' => $title,
                'description' => trim((string) ($techInput['description'] ?? '')) ?: null,
                'image' => $image,
                'alt' => $title.' technology compatibility for '.$product->name,
                'sort_order' => $techOrder++,
            ]);
        }

        // Create initial application categories and items
        $categoryOrder = 1;
        foreach ($request->input('application_categories', []) as $catIdx => $catInput) {
            $catTitle = trim((string) ($catInput['title'] ?? ''));
            if ($catTitle === '') {
                continue;
            }

            $category = $product->applicationCategories()->create([
                'title' => $catTitle,
                'slug' => Str::slug($catTitle),
                'has_carousel' => filter_var($catInput['has_carousel'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => $categoryOrder++,
            ]);

            $itemOrder = 1;
            foreach ($catInput['items'] ?? [] as $itemIdx => $itemInput) {
                $itemTitle = trim((string) ($itemInput['title'] ?? ''));
                if ($itemTitle === '') {
                    continue;
                }

                $itemImage = ! empty($itemInput['image']) ? trim((string) $itemInput['image']) : null;
                if ($request->hasFile("application_categories.{$catIdx}.items.{$itemIdx}.image_file")) {
                    $path = $request->file("application_categories.{$catIdx}.items.{$itemIdx}.image_file")
                        ->store('products/application-items', 'public');
                    $itemImage = 'storage/'.$path;
                }

                $category->items()->create([
                    'title' => $itemTitle,
                    'slug' => Str::slug($itemTitle),
                    'image' => $itemImage,
                    'alt' => $itemTitle,
                    'sort_order' => $itemOrder++,
                ]);
            }
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product "'.$validated['name'].'" created successfully! You can now manage its brands, benefits, and application categories below.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $categories = $this->getProductCategories();
        $product->load(['brands', 'benefits', 'technologies', 'applicationCategories.items']);
        $allBrands = Brand::orderBy('name')->get();
        $presetApplicationCategories = ProductApplicationCategory::getPresets();
        $presetCategoryItems = ProductApplicationCategory::getItemPresets();
        $presetTechnologies = ProductTechnology::getPresets();
        $existingApplicationCategories = ProductApplicationCategory::with(['product', 'items'])
            ->where('product_id', '!=', $product->id)
            ->orderBy('title')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'allBrands',
            'presetApplicationCategories',
            'presetCategoryItems',
            'presetTechnologies',
            'existingApplicationCategories'
        ));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $section = $request->input('_section');

        if ($section === 'benefits_header') {
            $validated = $request->validate([
                'benefits_overline' => ['nullable', 'string', 'max:120'],
                'benefits_title' => ['nullable', 'string', 'max:255'],
                'benefits_description' => ['nullable', 'string'],
            ]);

            $product->update($validated);

            return redirect()->route('admin.products.edit', $product)
                ->with('success', 'Key Benefits header updated successfully!');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,'.$product->id],
            'category' => ['nullable', 'string', 'max:255'],
            'badge_heading' => ['nullable', 'string', 'max:500'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'banner_image' => ['nullable', 'string', 'max:500'],
            'banner_image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'brochure_url' => ['nullable', 'string', 'max:500'],
            'brochure_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'benefits_overline' => ['nullable', 'string', 'max:120'],
            'benefits_title' => ['nullable', 'string', 'max:255'],
            'benefits_description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['category'] = ! empty($validated['category']) ? $validated['category'] : ($product->category ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        // Handle file removals
        if ($request->boolean('remove_banner_image')) {
            if ($product->banner_image && Str::startsWith($product->banner_image, 'storage/')) {
                Storage::disk('public')->delete(Str::after($product->banner_image, 'storage/'));
            }
            $validated['banner_image'] = null;
        }

        if ($request->boolean('remove_brochure')) {
            if ($product->brochure_url && Str::startsWith($product->brochure_url, 'storage/')) {
                Storage::disk('public')->delete(Str::after($product->brochure_url, 'storage/'));
            }
            $validated['brochure_url'] = null;
        }

        // Handle file uploads
        if ($request->hasFile('banner_image_file')) {
            $path = $request->file('banner_image_file')->store('products/banners', 'public');
            $validated['banner_image'] = 'storage/'.$path;
        }

        if ($request->hasFile('brochure_file')) {
            $path = $request->file('brochure_file')->store('brochures', 'public');
            $validated['brochure_url'] = 'storage/'.$path;
        }

        unset($validated['banner_image_file'], $validated['brochure_file']);

        $product->update($validated);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product "'.$product->name.'" updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product "'.$name.'" deleted successfully!');
    }

    /**
     * Get available product categories.
     *
     * @return list<string>
     */
    private function getProductCategories(): array
    {
        return [
            'Non-Tear Media',
            'Gloss Art Paper Media',
            'Inkjet Photo Media',
            'Digital Labels',
            'Multi-Purpose Labels',
            'Digital Wide-Format Media',
            'Reprographic Media',
            'Polyester Offset Plates',
            'Laser & Inkjet Positive Films',
        ];
    }
}
