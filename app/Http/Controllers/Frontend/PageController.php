<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CMS\Page;
use App\Services\Products\ProductService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function home()
    {
        try {
            $categories = $this->productService->getCategoriesWithProducts();
            $products = $this->productService->getAllActiveProducts();
        } catch (\Exception $e) {
            $categories = collect();
            $products = collect();
        }

        // Load CMS homepage and its blocks
        $page = \App\Models\CMS\Page::with(['details' => function($q){ $q->orderBy('position'); }])
            ->where('slug','home')->first();

        return view('welcome', compact('categories', 'products','page'));
    }

    public function support()
    {
        return view('frontend.pages.support');
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        abort_unless($page->is_published, 404);

        // Dedicated partner pages use custom templates
        if ($slug === 'for-agencies-and-businesses') {
            $page->load(['details' => function($q){ $q->orderBy('position'); }]);
            return view('frontend.pages.partners.agencies', compact('page'));
        }
        if ($slug === 'for-drivers') {
            $page->load(['details' => function($q){ $q->orderBy('position'); }]);
            return view('frontend.pages.partners.drivers', compact('page'));
        }

        return view('frontend.pages.dynamic', compact('page'));
    }
}
