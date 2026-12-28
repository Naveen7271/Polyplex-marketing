<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductTechnology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductTechnologyController
{
    /**
     * Store a newly created compatible technology for the product.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($request->filled('preset_key') && $request->input('preset_key') !== 'custom') {
            $presets = ProductTechnology::getPresets();
            $key = $request->input('preset_key');

            if (isset($presets[$key])) {
                $request->validate([
                    'image_file' => ['nullable', 'file', 'image', 'max:6144'],
                ]);

                $techData = $presets[$key];
                $techData['sort_order'] = (int) $request->input('sort_order', $product->technologies()->count() + 1);

                if ($request->filled('title')) {
                    $techData['title'] = $request->input('title');
                }
                if ($request->filled('description')) {
                    $techData['description'] = $request->input('description');
                }

                if ($request->hasFile('image_file')) {
                    $path = $request->file('image_file')->store('products/technologies', 'public');
                    $techData['image'] = 'storage/'.$path;
                }

                $product->technologies()->create($techData);

                return redirect()->to(route('admin.products.edit', $product).'#admin-compatible-technologies')
                    ->with('success', 'Compatible technology "'.$techData['title'].'" added successfully!');
            }
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (! isset($validated['sort_order'])) {
            $validated['sort_order'] = $product->technologies()->count() + 1;
        }

        if (empty($validated['alt'])) {
            $validated['alt'] = $validated['title'].' technology compatibility for '.$product->name;
        }

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products/technologies', 'public');
            $validated['image'] = 'storage/'.$path;
        }

        unset($validated['image_file']);

        $product->technologies()->create($validated);

        return redirect()->to(route('admin.products.edit', $product).'#admin-compatible-technologies')
            ->with('success', 'Compatible technology "'.$validated['title'].'" added successfully!');
    }

    /**
     * Remove the specified compatible technology from the product.
     */
    public function destroy(Product $product, ProductTechnology $technology): RedirectResponse
    {
        abort_unless($technology->product_id === $product->id, 404);

        $title = $technology->title;

        if ($technology->image && Str::startsWith($technology->image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($technology->image, 'storage/'));
        }

        $technology->delete();

        return redirect()->to(route('admin.products.edit', $product).'#admin-compatible-technologies')
            ->with('success', 'Compatible technology "'.$title.'" removed successfully!');
    }
}
