<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ProductTrait;
use Statamic\Facades\Collection;
use Statamic\Facades\Term;
use Statamic\View\View;

/**
 * Class ProductController
 * @package App\Http\Controllers
 */
class ProductController extends Controller
{
    use ProductTrait;

    /**
     * Products index
     *
     * @param $category_id string Category ID
     * @param $brand_id string Brand ID
     * @return View
     */
    public function index(string $category_id, string $brand_id): View
    {
        $products = Collection::find('products')
            ->queryEntries()
            ->whereTaxonomy('product_categories::' . $category_id)
            ->whereTaxonomy('brand::' . $brand_id);

        if (request()->has('product_filters')) {
            foreach (request()->get('product_filters') as $filter) {
                $products->whereTaxonomy('product_filters::' . $filter);
            }
        }

        $products = $products->get();

        return (new View)
            ->template('products.index')
            ->layout('layout')
            ->with([
                'results' => $products,
//                'links' => $products->links('partials.pagination'),
                'results_total' => $products->count(),
                'category_id' => $category_id,
                'category' => Term::find('product_categories::' . $category_id),
                'brand_id' => $brand_id,
                'brand' => Term::find('brand::' . $brand_id),
                'product_filters' => $this->generateFilters($category_id, $brand_id),
                'title' => 'Products'
            ]);
    }

    /**
     * Product show
     *
     * @param string $category_id string Category ID
     * @param string $brand_id Brand ID
     * @param string $product_id
     * @return View
     */
    public function show(string $category_id, string $brand_id, string $product_id): View
    {
        $product = Collection::find('products')->queryEntries()->where('slug', $product_id)->first();

        return (new View)
            ->template('products.show')
            ->layout('layout')
            ->with([
                'url' => config('app.url') . $product->url(),
                'category_id' => $category_id,
                'category' => Term::find('product_categories::' . $category_id),
                'brand_id' => $brand_id,
                'brand' => Term::find('brand::' . $brand_id),
                'product_id' => $product_id,
                'product' => $product,
                'title' => $product->title,
                'seo_page_title' => $product->seo_page_title,
                'seo_meta_description' => $product->seo_meta_description,
                'seo_canonical' => $product->seo_canonical,
                'seo_list_on_google' => $product->seo_list_on_google
            ]);
    }

    /**
     * Show product top level
     *
     * @param string $product_id Product ID
     * @return View
     */
    public function single(string $product_id): View
    {
        $product = Collection::find('products')->queryEntries()->where('slug', $product_id)->first();

        return (new View)
            ->template('products.show')
            ->layout('layout')
            ->with([
                'url' => config('app.url') . $product->url(),
                'product_id' => $product_id,
                'product' => $product,
                'title' => $product->title,
                'seo_page_title' => $product->seo_page_title,
                'seo_meta_description' => $product->seo_meta_description,
                'seo_canonical' => $product->seo_canonical,
                'seo_list_on_google' => $product->seo_list_on_google
            ]);
    }
}
