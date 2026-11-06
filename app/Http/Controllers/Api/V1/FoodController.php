<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Food;

class FoodController extends Controller
{
    /**
     * GET /api/v1/products
     *
     * Returns every food record.
     */
    public function index()
    {
        return Food::all();
    }
}
