<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\BrandProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBrandProductCategoryController
{
    /**
     * Store a newly created product catalog category for the brand.
     */
    public function store(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        if (! isset($validated['sort_order'])) {
            $validated['sort_order'] = $brand->productCategories()->count() + 1;
        }

        $category = $brand->productCategories()->create($validated);

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Catalog category "'.$category->name.'" added successfully!');
    }

    /**
     * Update the specified product catalog category.
     */
    public function update(Request $request, Brand $brand, BrandProductCategory $category): RedirectResponse
    {
        abort_unless($category->brand_id === $brand->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Catalog category "'.$category->name.'" updated successfully!');
    }

    /**
     * Remove the specified product catalog category and its products.
     */
    public function destroy(Brand $brand, BrandProductCategory $category): RedirectResponse
    {
        abort_unless($category->brand_id === $brand->id, 404);

        $name = $category->name;
        $category->delete();

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Catalog category "'.$name.'" removed successfully!');
    }
}
