<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Queries\ProductQuery;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request, ProductQuery $productQuery)
    {
        $products = $productQuery
            ->build($request)
            ->paginate($request->perPage())
            ->appends($request->query());

        return ProductResource::collection($products);
    }
}
