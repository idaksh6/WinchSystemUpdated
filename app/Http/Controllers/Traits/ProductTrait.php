<?php

namespace App\Http\Controllers\Traits;

use Statamic\Facades\Collection;
use Statamic\Facades\Term;

/**
 * Trait ProductTrait
 * @package App\Http\Controllers\Traits
 */
trait ProductTrait
{

    private function generateFilters(string $category_id, string $brand_id): array
    {
        $products = Collection::find('products')
            ->queryEntries()
            ->whereTaxonomy('product_categories::' . $category_id)
            ->whereTaxonomy('brand::' . $brand_id)
            ->get();

        $filter_ids = [];

        foreach ($products as $product) {
            if (!!$product->product_filters) {
                if (is_string($product->product_filters)) {
                    array_push($filter_ids, $product->product_filters);
                } else {
                    foreach ($product->product_filters as $filter) {
                        array_push($filter_ids, $filter->slug);
                    }
                }
            }
        }

        $filter_ids = array_values(array_unique($filter_ids));
        $filters = [];

        foreach ($filter_ids as $filter_id) {
            if ($term = Term::find('product_filters::' . $filter_id)) {
                array_push($filters, $term);
            }
        }

        return $filters;
    }
}
