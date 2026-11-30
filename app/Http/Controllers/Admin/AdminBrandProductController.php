<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\BrandProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBrandProductController
{
    /**
     * Store a newly created brand product SKU.
     */
    public function store(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $this->validateProductRequest($request, $brand);
        $data = $this->prepareProductPayload($request, $validated);

        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $brand->brandProducts()->count() + 1;
        }

        if ($request->hasFile('literature_file')) {
            $path = $request->file('literature_file')->store('brand-literature', 'public');
            $data['literature_url'] = 'storage/'.$path;
        }

        $product = $brand->brandProducts()->create($data);

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Product "'.$product->name.'" added to '.$brand->name.'!');
    }

    /**
     * Update the specified brand product SKU.
     */
    public function update(Request $request, Brand $brand, BrandProduct $brandProduct): RedirectResponse
    {
        abort_unless($brandProduct->brand_id === $brand->id, 404);

        $validated = $this->validateProductRequest($request, $brand);
        $data = $this->prepareProductPayload($request, $validated);

        if ($request->boolean('remove_literature')) {
            $this->deleteStoredLiterature($brandProduct);
            $data['literature_url'] = null;
        }

        if ($request->hasFile('literature_file')) {
            $this->deleteStoredLiterature($brandProduct);
            $path = $request->file('literature_file')->store('brand-literature', 'public');
            $data['literature_url'] = 'storage/'.$path;
        }

        $brandProduct->update($data);

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Product "'.$brandProduct->name.'" updated successfully!');
    }

    /**
     * Remove the specified brand product SKU.
     */
    public function destroy(Brand $brand, BrandProduct $brandProduct): RedirectResponse
    {
        abort_unless($brandProduct->brand_id === $brand->id, 404);

        $this->deleteStoredLiterature($brandProduct);

        $name = $brandProduct->name;
        $brandProduct->delete();

        return redirect()->to(route('admin.brands.edit', $brand).'#brand-catalog-admin')
            ->with('success', 'Product "'.$name.'" removed from '.$brand->name.'!');
    }

    /**
     * Validate request input for creating or updating a brand product.
     *
     * @return array<string, mixed>
     */
    private function validateProductRequest(Request $request, Brand $brand): array
    {
        return $request->validate([
            'brand_product_category_id' => [
                'nullable',
                Rule::exists('brand_product_categories', 'id')->where('brand_id', $brand->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'order_code' => ['nullable', 'string', 'max:255'],
            'tags_text' => ['nullable', 'string', 'max:1000'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
            'headline' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string'],
            'specifications_text' => ['nullable', 'string'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.label' => ['nullable', 'string', 'max:255'],
            'specifications.*.value' => ['nullable', 'string', 'max:1000'],
            'compatibility_notes_text' => ['nullable', 'string'],
            'compatibility_notes' => ['nullable', 'array'],
            'compatibility_notes.*' => ['string'],
            'durability_notes_text' => ['nullable', 'string'],
            'durability_notes' => ['nullable', 'array'],
            'durability_notes.*' => ['string'],
            'literature_url' => ['nullable', 'string', 'max:500'],
            'literature_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * Transform validated fields into database-ready attribute array.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareProductPayload(Request $request, array $validated): array
    {
        $payload = BrandProduct::parseCatalogInput($validated);
        $payload['brand_product_category_id'] = $validated['brand_product_category_id'] ?? null;

        if ($request->filled('sort_order')) {
            $payload['sort_order'] = (int) $validated['sort_order'];
        }

        return $payload;
    }

    /**
     * Delete uploaded literature file if stored locally on public disk.
     */
    private function deleteStoredLiterature(BrandProduct $brandProduct): void
    {
        if ($brandProduct->literature_url && Str::startsWith($brandProduct->literature_url, 'storage/')) {
            Storage::disk('public')->delete(Str::after($brandProduct->literature_url, 'storage/'));
        }
    }
}
