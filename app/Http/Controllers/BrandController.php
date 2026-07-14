<?php

namespace App\Http\Controllers;

use Statamic\Facades\Collection;
use Statamic\Facades\Term;
use Statamic\View\View;

/**
 * Class BrandController
 * @package App\Http\Controllers
 */
class BrandController extends Controller
{

    /**
     * Brand show page
     *
     * @param $category_id string Category ID
     * @return View
     */
    public function index(string $category_id): View
    {
        $products = Collection::find('products')
            ->queryEntries()
            ->whereTaxonomy('product_categories::' . $category_id)
            ->get();

        $brand_terms = [];

        foreach ($products as $product) {
            array_push($brand_terms, $product->brand->slug);
        }
        $brand_terms = array_unique($brand_terms);
        $brands = [];
        foreach ($brand_terms as $term) {
            array_push($brands, Term::find('brand::' . $term));
        }

        $category = Term::find('product_categories::' . $category_id);

        return (new View)
            ->template('products.brands')
            ->layout('layout')
            ->with([
                'title' => 'Brands',
                'brands' => $brands,
                'category' => $category,
                'category_id' => $category_id,
            ]);
    }
}
