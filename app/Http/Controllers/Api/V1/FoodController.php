<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Filters\V1\FoodFilter;
use App\Http\Requests\Api\V1\StoreFoodRequest;

class FoodController extends APIController
{
    /**
     * GET /api/v1/products
     *
     * Returns a paginated list of products.
     * Each product is transformed by FoodResource.
     */
    public function index(FoodFilter $filters)
    {
        // Apply the filters from the URL (?Status=A, ?product=*x*, ?include=author ...)
        return FoodResource::collection(Food::filter($filters)->paginate()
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

    /**
     * POST /api/v1/products
     * Validates the body with StoreFoodRequest, then creates a new product.
     * Laravel answers 201 Created automatically for a newly created resource.
     */
    public function store(StoreFoodRequest $request)
    {
        // mappedAttributes() converts the nested JSON into database columns
        return new FoodResource(Food::create($request->mappedAttributes()));
    }
}
