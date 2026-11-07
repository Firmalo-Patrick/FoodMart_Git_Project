<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;

class FoodController extends APIController
{
    /**
     * GET /api/v1/products
     *
     * Returns a paginated list of products.
     * Each product is transformed by FoodResource.
     */
    public function index()
    {
        // Start the query
        $query = Food::query();

        // ?include=author: eager load the authors
        if ($this->include('author')) {
            $query->with('author');
        }

        // Return 15 products per page
        return FoodResource::collection(
            $query->paginate(15)
        );
    }

    /**
     * GET /api/v1/products/{product}
     *
     * Returns one product.
     */
    public function show(Food $product)
    {
        // ?include=author: load the author of this product
        if ($this->include('author')) {
            $product->load('author');
        }

        return new FoodResource($product);
    }
}
